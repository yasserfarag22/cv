<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckResumeLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If no user, redirect to login
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول أولاً');
        }

        // Check if user can create more resumes
        if (!$user->canCreateResume()) {
            $subscription = $user->activeSubscription;

            if (!$subscription) {
                // Free user reached limit
                return redirect()
                    ->route('subscription.plans')
                    ->with('error', 'لقد وصلت للحد الأقصى المجاني (سيرة واحدة). اشترك في إحدى خططنا لإنشاء المزيد من السير الذاتية!')
                    ->with('info', 'ابدأ بخطة Basic للحصول على 5 سير ذاتية أو Pro لسير غير محدودة');
            } else {
                // Subscribed user reached their plan limit
                $currentPlan = $subscription->plan;
                $maxResumes = $currentPlan->limits['max_resumes'] ?? 1;
                $currentCount = $user->resumes()->count();

                return redirect()
                    ->route('dashboard')
                    ->with('error', "لقد وصلت للحد الأقصى من السير الذاتية في خطة {$currentPlan->name} ({$currentCount}/{$maxResumes})")
                    ->with('upgrade_plan', true);
            }
        }

        return $next($request);
    }
}
