<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get statistics
        $stats = [
            'total_resumes' => $user->resumes()->count(),
            'total_views' => $user->resumes()->sum('views_count'),
            'public_resumes' => $user->resumes()->where('is_public', true)->count(),
            'completed_resumes' => $user->resumes()->get()->filter(fn($r) => $r->isComplete())->count(),
        ];

        // Get recent resumes
        $resumes = $user->resumes()
            ->with('template')
            ->latest()
            ->take(5)
            ->get();

        // Get active subscription
        $subscription = $user->activeSubscription;

        // Calculate limits
        $limits = [
            'max_resumes' => $subscription ? ($subscription->plan->limits['max_resumes'] ?? 1) : 1,
            'current_resumes' => $user->resumes()->count(),
            'unlimited' => $subscription && ($subscription->plan->limits['max_resumes'] ?? 0) >= 999999,
            'can_create' => $user->canCreateResume(),
        ];

        $usagePercentage = $user->getResumeUsagePercentage();

        // Get popular templates
        $popularTemplates = Template::where('is_active', true)
            ->orderByDesc('downloads_count')
            ->take(3)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'resumes',
            'subscription',
            'limits',
            'usagePercentage',
            'popularTemplates'
        ));
    }

    /**
     * Display user's resumes
     */
    public function myResumes()
    {
        $resumes = auth()->user()
            ->resumes()
            ->with('template')
            ->withCount('sections')
            ->latest()
            ->paginate(12);

        return view('dashboard.resumes', compact('resumes'));
    }

    /**
     * Display settings page
     */
    public function settings()
    {
        $user = auth()->user();
        $user->load('profile');

        return view('dashboard.settings', compact('user'));
    }

    /**
     * Update user settings
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:500',
            'linkedin_url' => 'nullable|url',
            'website_url' => 'nullable|url',
            'language' => 'nullable|in:ar,en',
            'timezone' => 'nullable|string',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Update user
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $validated['phone'] ?? null,
                'country' => $validated['country'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'linkedin_url' => $validated['linkedin_url'] ?? null,
                'website_url' => $validated['website_url'] ?? null,
                'language' => $validated['language'] ?? 'ar',
                'timezone' => $validated['timezone'] ?? 'Africa/Cairo',
            ]
        );

        // Update password if provided
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
            }

            $user->update([
                'password' => Hash::make($validated['new_password']),
            ]);
        }

        return redirect()
            ->route('dashboard.settings')
            ->with('success', 'تم تحديث الإعدادات بنجاح');
    }
}
