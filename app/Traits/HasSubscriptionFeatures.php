<?php

namespace App\Traits;

use App\Models\Subscription;

trait HasSubscriptionFeatures
{
    /**
     * Get active subscription
     */
    public function getActiveSubscriptionAttribute(): ?Subscription
    {
        return $this->subscriptions()
            ->whereIn('status', ['active', 'trial'])
            ->where(function($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->first();
    }

    /**
     * Check if user has active subscription
     */
    public function hasActiveSubscription(): bool
    {
        return $this->activeSubscription !== null;
    }

    /**
     * Check if user is on trial
     */
    public function onTrial(): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->status === 'trial' &&
            $subscription->trial_ends_at &&
            $subscription->trial_ends_at->isFuture();
    }

    /**
     * Check if subscribed to specific plan
     */
    public function subscribedToPlan(string $planSlug): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->plan->slug === $planSlug;
    }

    /**
     * Check if user can create more resumes
     */
    public function canCreateResume(): bool
    {
        $subscription = $this->activeSubscription;

        // Free users: 1 resume only
        if (!$subscription) {
            return $this->resumes()->count() < 1;
        }

        $maxResumes = $subscription->plan->limits['max_resumes'] ?? 1;

        // Unlimited resumes (Pro plan)
        if ($maxResumes >= 999999) {
            return true;
        }

        return $this->resumes()->count() < $maxResumes;
    }

    /**
     * Get remaining resumes count
     */
    public function getRemainingResumesCount(): int
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return max(0, 1 - $this->resumes()->count());
        }

        $maxResumes = $subscription->plan->limits['max_resumes'] ?? 1;

        if ($maxResumes >= 999999) {
            return 999999; // Unlimited
        }

        return max(0, $maxResumes - $this->resumes()->count());
    }

    /**
     * Get resume usage percentage
     */
    public function getResumeUsagePercentage(): int
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            $current = $this->resumes()->count();
            return min(100, ($current / 1) * 100);
        }

        $maxResumes = $subscription->plan->limits['max_resumes'] ?? 1;

        // Unlimited plan
        if ($maxResumes >= 999999) {
            return 0;
        }

        $current = $this->resumes()->count();
        return min(100, (int) (($current / $maxResumes) * 100));
    }

    /**
     * Check if user can remove watermark
     */
    public function canRemoveWatermark(): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->plan->limits['remove_watermark'] ?? false;
    }

    /**
     * Check if user can access premium templates
     */
    public function canAccessPremiumTemplates(): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->plan->limits['premium_templates'] ?? false;
    }

    /**
     * Check if user can use AI features
     */
    public function canUseAI(): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        $aiWordsLimit = $subscription->plan->limits['ai_words_limit'] ?? 0;

        return $aiWordsLimit > 0;
    }

    /**
     * Get remaining AI words
     */
    public function getRemainingAiWords(): int
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return 0;
        }

        $limit = $subscription->plan->limits['ai_words_limit'] ?? 0;

        if ($limit >= 999999) {
            return 999999; // Unlimited
        }

        // TODO: Track actual AI usage
        $used = 0;

        return max(0, $limit - $used);
    }

    /**
     * Check if user can access specific feature
     */
    public function canAccessFeature(string $feature): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->plan->limits[$feature] ?? false;
    }

    /**
     * Check if user can export in format
     */
    public function canExportAs(string $format): bool
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            // Free users can only export PDF
            return $format === 'pdf';
        }

        $exportFormats = $subscription->plan->limits['export_formats'] ?? ['pdf'];

        return in_array($format, $exportFormats);
    }

    /**
     * Get plan name
     */
    public function getPlanName(): string
    {
        $subscription = $this->activeSubscription;

        return $subscription ? $subscription->plan->name : 'مجاني';
    }

    /**
     * Check if plan is free
     */
    public function isFreePlan(): bool
    {
        return !$this->hasActiveSubscription();
    }

    /**
     * Check if plan is basic
     */
    public function isBasicPlan(): bool
    {
        return $this->subscribedToPlan('basic');
    }

    /**
     * Check if plan is pro
     */
    public function isProPlan(): bool
    {
        return $this->subscribedToPlan('pro');
    }
}
