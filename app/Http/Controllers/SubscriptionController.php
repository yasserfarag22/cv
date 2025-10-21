<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\Payment;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Display subscription plans
     */
    public function plans()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $currentSubscription = auth()->check()
            ? auth()->user()->activeSubscription
            : null;

        $userResumesCount = auth()->check()
            ? auth()->user()->resumes()->count()
            : 0;

        return view('subscriptions.plans', compact('plans', 'currentSubscription', 'userResumesCount'));
    }

    /**
     * Show subscription checkout
     */
    public function checkout(SubscriptionPlan $plan)
    {
        $user = auth()->user();

        // Check if already subscribed to this plan
        if ($user->activeSubscription && $user->activeSubscription->plan_id === $plan->id) {
            return redirect()
                ->route('subscription.plans')
                ->with('info', 'أنت مشترك بالفعل في هذه الخطة');
        }

        // Calculate pricing
        $pricing = $this->subscriptionService->calculatePricing($plan, $user);

        return view('subscriptions.checkout', compact('plan', 'pricing'));
    }

    /**
     * Process subscription
     */
    public function subscribe(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:card,paypal,bank_transfer',
            'billing_period' => 'sometimes|in:monthly,yearly',
            'coupon_code' => 'nullable|string',
        ]);

        $user = auth()->user();

        try {
            // Process subscription
            $subscription = $this->subscriptionService->createSubscription(
                $user,
                $plan,
                $validated['payment_method'],
                $validated['coupon_code'] ?? null
            );

            // For demo purposes, we'll mark payment as completed
            // In production, integrate with Stripe/PayPal webhooks
            if ($plan->price > 0) {
                Payment::create([
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'transaction_id' => 'TXN-' . strtoupper(Str::random(16)),
                    'amount' => $plan->price,
                    'currency' => 'USD',
                    'status' => 'completed',
                    'payment_method' => $validated['payment_method'],
                ]);
            }

            return redirect()
                ->route('subscription.success')
                ->with('success', 'تم الاشتراك بنجاح!');

        } catch (\Exception $e) {
            \Log::error('Subscription Error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء معالجة الاشتراك. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * Subscription success page
     */
    public function success()
    {
        $subscription = auth()->user()->activeSubscription;

        if (!$subscription) {
            return redirect()->route('subscription.plans');
        }

        return view('subscriptions.success', compact('subscription'));
    }

    /**
     * Show current subscription
     */
    public function current()
    {
        $user = auth()->user();
        $subscription = $user->activeSubscription;

        if (!$subscription) {
            return redirect()
                ->route('subscription.plans')
                ->with('info', 'ليس لديك اشتراك نشط حالياً');
        }

        // Get usage statistics
        $usage = $this->subscriptionService->getUsageStats($user);

        // Get payment history
        $payments = Payment::where('user_id', $user->id)
            ->with('subscription.plan')
            ->latest()
            ->paginate(10);

        return view('subscriptions.current', compact('subscription', 'usage', 'payments'));
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request)
    {
        $subscription = auth()->user()->activeSubscription;

        if (!$subscription) {
            return redirect()
                ->route('subscription.plans')
                ->with('error', 'لا يوجد اشتراك نشط');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
            'feedback' => 'nullable|string|max:1000',
        ]);

        try {
            $this->subscriptionService->cancelSubscription(
                $subscription,
                $validated['reason'] ?? null,
                $validated['feedback'] ?? null
            );

            return redirect()
                ->route('dashboard')
                ->with('success', 'تم إلغاء الاشتراك. سيظل نشطاً حتى ' . $subscription->current_period_end->format('Y-m-d'));

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء إلغاء الاشتراك');
        }
    }

    /**
     * Resume canceled subscription
     */
    public function resume()
    {
        $user = auth()->user();
        $subscription = $user->subscriptions()
            ->where('status', 'canceled')
            ->latest()
            ->first();

        if (!$subscription || $subscription->ends_at->isPast()) {
            return redirect()
                ->route('subscription.plans')
                ->with('error', 'لا يمكن استئناف هذا الاشتراك');
        }

        try {
            $this->subscriptionService->resumeSubscription($subscription);

            return redirect()
                ->route('subscription.current')
                ->with('success', 'تم استئناف الاشتراك بنجاح');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء استئناف الاشتراك');
        }
    }

    /**
     * Swap to different plan
     */
    public function swap(Request $request, SubscriptionPlan $plan)
    {
        $subscription = auth()->user()->activeSubscription;

        if (!$subscription) {
            return redirect()->route('subscription.checkout', $plan);
        }

        if ($subscription->plan_id === $plan->id) {
            return redirect()
                ->back()
                ->with('info', 'أنت مشترك بالفعل في هذه الخطة');
        }

        try {
            $this->subscriptionService->swapPlan($subscription, $plan);

            return redirect()
                ->route('subscription.current')
                ->with('success', 'تم تغيير الخطة بنجاح');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تغيير الخطة');
        }
    }

    /**
     * Download invoice
     */
    public function downloadInvoice(Payment $payment)
    {
        $this->authorize('view', $payment);

        $invoice = $this->subscriptionService->generateInvoice($payment);

        return response()->streamDownload(function() use ($invoice) {
            echo $invoice;
        }, 'invoice-' . $payment->transaction_id . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Apply coupon code
     */
    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        try {
            $discount = $this->subscriptionService->validateCoupon(
                $validated['code'],
                $validated['plan_id']
            );

            return response()->json([
                'success' => true,
                'discount' => $discount,
                'message' => 'تم تطبيق كود الخصم بنجاح',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Payment webhook (for Stripe/PayPal)
     */
    public function webhook(Request $request)
    {
        try {
            $this->subscriptionService->handleWebhook($request->all());

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            \Log::error('Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook failed'], 500);
        }
    }
}
