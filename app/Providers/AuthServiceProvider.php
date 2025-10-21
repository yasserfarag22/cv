<?php

namespace App\Providers;

use App\Models\Resume;
use App\Models\Template;
use App\Policies\ResumePolicy;
use App\Policies\TemplatePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Resume::class => ResumePolicy::class,
        Template::class => TemplatePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Additional Gates if needed
        Gate::define('access-admin', function ($user) {
            return $user->is_admin ?? false;
        });

        Gate::define('use-ai-features', function ($user) {
            return $user->hasActiveSubscription() && $user->getAiWordsLimit() > 0;
        });

        Gate::define('remove-watermark', function ($user) {
            return $user->canRemoveWatermark();
        });

        Gate::define('create-unlimited-resumes', function ($user) {
            $subscription = $user->activeSubscription;
            if (!$subscription) {
                return false;
            }
            return ($subscription->plan->limits['max_resumes'] ?? 1) >= 999999;
        });
    }
}
