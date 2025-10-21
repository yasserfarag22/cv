<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $feature = null): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user has active subscription
        if (!$user->hasActiveSubscription()) {
            return redirect()
                ->route('subscription.plans')
                ->with('error', 'يجب الاشتراك في إحدى الخطط للوصول لهذه الميزة');
        }

        // Check specific feature if provided
        if ($feature) {
            $subscription = $user->activeSubscription;
            $limits = $subscription->plan->limits;

            // Example: check if feature is available
            if (!($limits[$feature] ?? false)) {
                return redirect()
                    ->back()
                    ->with('error', 'هذه الميزة غير متاحة في خطتك الحالية');
            }
        }

        return $next($request);
    }
}
