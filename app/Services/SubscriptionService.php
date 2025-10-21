<?php

namespace App\Services;

use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SubscriptionService
{
    /**
     * Create new subscription
     */
    public function createSubscription(
        User $user,
        SubscriptionPlan $plan,
        string $paymentMethod,
        ?string $couponCode = null
    ): Subscription {
        return DB::transaction(function() use ($user, $plan, $paymentMethod, $couponCode) {

            // Cancel existing subscription if any
            if ($existingSub = $user->activeSubscription) {
                $existingSub->update([
                    'status' => 'canceled',
                    'ends_at' => now(),
                ]);
            }

            // Calculate dates
            $startsAt = now();
            $trialEndsAt = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;
            $periodEnd = $plan->billing_period === 'yearly'
                ? now()->addYear()
                : now()->addMonth();

            // Create subscription
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $plan->id,
                'status' => $plan->trial_days > 0 ? 'trial' : 'active',
                'trial_ends_at' => $trialEndsAt,
                'current_period_start' => $startsAt,
                'current_period_end' => $periodEnd,
            ]);

            // Log activity
            activity()
                ->causedBy($user)
                ->performedOn($subscription)
                ->log('Subscribed to ' . $plan->name);

            return $subscription;
        });
    }

    /**
     * Cancel subscription
     */
    public function cancelSubscription(
        Subscription $subscription,
        ?string $reason = null,
        ?string $feedback = null
    ): bool {
        $subscription->update([
            'status' => 'canceled',
            'ends_at' => $subscription->current_period_end ?? now(),
        ]);

        // Log cancellation
        activity()
            ->causedBy($subscription->user)
            ->performedOn($subscription)
            ->withProperties([
                'reason' => $reason,
                'feedback' => $feedback,
            ])
            ->log('Subscription canceled');

        // TODO: Send cancellation email
        // TODO: Cancel at payment gateway (Stripe/PayPal)

        return true;
    }

    /**
     * Resume subscription
     */
    public function resumeSubscription(Subscription $subscription): bool
    {
        $subscription->update([
            'status' => 'active',
            'ends_at' => null,
        ]);

        activity()
            ->causedBy($subscription->user)
            ->performedOn($subscription)
            ->log('Subscription resumed');

        return true;
    }

    /**
     * Swap subscription plan
     */
    public function swapPlan(Subscription $subscription, SubscriptionPlan $newPlan): Subscription
    {
        return DB::transaction(function() use ($subscription, $newPlan) {
            $oldPlan = $subscription->plan;

            // Calculate prorated amount if needed
            $proratedAmount = $this->calculateProration($subscription, $newPlan);

            // Update subscription
            $subscription->update([
                'subscription_plan_id' => $newPlan->id,
            ]);

            // Create payment record for difference if upgrading
            if ($proratedAmount > 0) {
                Payment::create([
                    'user_id' => $subscription->user_id,
                    'subscription_id' => $subscription->id,
                    'transaction_id' => 'SWAP-' . strtoupper(\Str::random(16)),
                    'amount' => $proratedAmount,
                    'currency' => 'USD',
                    'status' => 'completed',
                    'payment_method' => 'card',
                    'metadata' => [
                        'type' => 'plan_swap',
                        'from_plan' => $oldPlan->name,
                        'to_plan' => $newPlan->name,
                    ],
                ]);
            }

            activity()
                ->causedBy($subscription->user)
                ->performedOn($subscription)
                ->withProperties([
                    'from_plan' => $oldPlan->name,
                    'to_plan' => $newPlan->name,
                ])
                ->log('Swapped subscription plan');

            return $subscription->fresh();
        });
    }

    /**
     * Calculate prorated amount
     */
    protected function calculateProration(Subscription $subscription, SubscriptionPlan $newPlan): float
    {
        $oldPlan = $subscription->plan;

        // If downgrading, no charge
        if ($newPlan->price <= $oldPlan->price) {
            return 0;
        }

        // Calculate remaining days
        $totalDays = $subscription->current_period_start->diffInDays($subscription->current_period_end);
        $remainingDays = now()->diffInDays($subscription->current_period_end);

        if ($remainingDays <= 0) {
            return $newPlan->price;
        }

        // Calculate prorated amount
        $dailyRate = ($newPlan->price - $oldPlan->price) / $totalDays;
        $proratedAmount = $dailyRate * $remainingDays;

        return max(0, $proratedAmount);
    }

    /**
     * Get usage statistics
     */
    public function getUsageStats(User $user): array
    {
        $subscription = $user->activeSubscription;

        if (!$subscription) {
            return [
                'resumes' => [
                    'used' => $user->resumes()->count(),
                    'limit' => 1,
                    'percentage' => 100,
                ],
            ];
        }

        $limits = $subscription->plan->limits;

        $resumesUsed = $user->resumes()->count();
        $resumesLimit = $limits['max_resumes'] ?? 1;

        return [
            'resumes' => [
                'used' => $resumesUsed,
                'limit' => $resumesLimit,
                'unlimited' => $resumesLimit >= 999999,
                'percentage' => $resumesLimit >= 999999 ? 0 : ($resumesUsed / $resumesLimit) * 100,
            ],
            'ai_words' => [
                'used' => 0, // TODO: Track AI usage
                'limit' => $limits['ai_words_limit'] ?? 0,
                'unlimited' => ($limits['ai_words_limit'] ?? 0) >= 999999,
            ],
            'templates' => [
                'available' => $limits['max_templates'] ?? 5,
                'unlimited' => ($limits['max_templates'] ?? 5) >= 999999,
            ],
        ];
    }

    /**
     * Calculate pricing with discounts
     */
    public function calculatePricing(SubscriptionPlan $plan, ?User $user = null): array
    {
        $basePrice = $plan->price;
        $discount = 0;
        $finalPrice = $basePrice;

        // Apply first-time user discount
        if ($user && !$user->subscriptions()->exists()) {
            $discount = $basePrice * 0.20; // 20% off for first subscription
        }

        $finalPrice = max(0, $basePrice - $discount);

        return [
            'base_price' => $basePrice,
            'discount' => $discount,
            'final_price' => $finalPrice,
            'currency' => 'USD',
            'period' => $plan->billing_period,
        ];
    }

    /**
     * Validate coupon code
     */
    public function validateCoupon(string $code, int $planId): array
    {
        // TODO: Implement coupon system
        // For now, return demo data

        $demoCode = 'WELCOME20';
        if (strtoupper($code) === $demoCode) {
            return [
                'valid' => true,
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'message' => 'خصم 20% على أول اشتراك',
            ];
        }

        throw new \Exception('كود الخصم غير صالح');
    }

    /**
     * Generate invoice PDF
     */
    public function generateInvoice(Payment $payment): string
    {
        $data = [
            'payment' => $payment->load('user', 'subscription.plan'),
            'invoice_number' => 'INV-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT),
            'date' => now()->format('Y-m-d'),
        ];

        $pdf = Pdf::loadView('invoices.template', $data);

        return $pdf->output();
    }

    /**
     * Handle payment webhook
     */
    public function handleWebhook(array $payload): void
    {
        // TODO: Implement Stripe/PayPal webhook handling

        $eventType = $payload['type'] ?? null;

        switch ($eventType) {
            case 'payment_intent.succeeded':
                $this->handleSuccessfulPayment($payload);
                break;

            case 'payment_intent.failed':
                $this->handleFailedPayment($payload);
                break;

            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($payload);
                break;
        }
    }

    /**
     * Handle successful payment
     */
    protected function handleSuccessfulPayment(array $payload): void
    {
        // Implementation depends on payment gateway
    }

    /**
     * Handle failed payment
     */
    protected function handleFailedPayment(array $payload): void
    {
        // Implementation depends on payment gateway
    }

    /**
     * Handle subscription deleted
     */
    protected function handleSubscriptionDeleted(array $payload): void
    {
        // Implementation depends on payment gateway
    }

    /**
     * Check if user can access feature
     */
    public function canAccessFeature(User $user, string $feature): bool
    {
        $subscription = $user->activeSubscription;

        if (!$subscription) {
            return false;
        }

        $limits = $subscription->plan->limits;

        return $limits[$feature] ?? false;
    }

    /**
     * Get remaining AI words
     */
    public function getRemainingAiWords(User $user): int
    {
        $subscription = $user->activeSubscription;

        if (!$subscription) {
            return 0;
        }

        $limit = $subscription->plan->limits['ai_words_limit'] ?? 0;
        $used = 0; // TODO: Track actual usage

        return max(0, $limit - $used);
    }
}
