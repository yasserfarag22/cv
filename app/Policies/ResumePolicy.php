<?php

namespace App\Policies;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ResumePolicy
{
    /**
     * Determine whether the user can view any resumes.
     */
    public function viewAny(User $user): bool
    {
        // Any authenticated user can view their resumes list
        return true;
    }

    /**
     * Determine whether the user can view the resume.
     */
    public function view(?User $user, Resume $resume): bool
    {
        // Public resumes can be viewed by anyone
        if ($resume->is_public) {
            return true;
        }

        // Owner can always view their resume
        if ($user && $user->id === $resume->user_id) {
            return true;
        }

        // Others cannot view private resumes
        return false;
    }

    /**
     * Determine whether the user can create resumes.
     */
    public function create(User $user): Response
    {
        // Check if user can create more resumes
        if (!$user->canCreateResume()) {
            $subscription = $user->activeSubscription;

            if (!$subscription) {
                return Response::deny(
                    'لقد وصلت للحد الأقصى المجاني (سيرة واحدة). اشترك للحصول على المزيد!'
                );
            }

            $maxResumes = $subscription->plan->limits['max_resumes'] ?? 1;
            $currentCount = $user->resumes()->count();

            return Response::deny(
                "لقد وصلت للحد الأقصى ({$currentCount}/{$maxResumes}). قم بترقية خطتك لإنشاء المزيد من السير الذاتية."
            );
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the resume.
     */
    public function update(User $user, Resume $resume): bool
    {
        // Only the owner can update their resume
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can delete the resume.
     */
    public function delete(User $user, Resume $resume): bool
    {
        // Only the owner can delete their resume
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can restore the resume.
     */
    public function restore(User $user, Resume $resume): bool
    {
        // Only the owner can restore their soft-deleted resume
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can permanently delete the resume.
     */
    public function forceDelete(User $user, Resume $resume): bool
    {
        // Only the owner can permanently delete their resume
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can duplicate the resume.
     */
    public function duplicate(User $user, Resume $resume): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك نسخ سيرة ذاتية لا تملكها');
        }

        // Check if user can create more resumes
        if (!$user->canCreateResume()) {
            $subscription = $user->activeSubscription;

            if (!$subscription) {
                return Response::deny(
                    'لقد وصلت للحد الأقصى المجاني. اشترك لنسخ المزيد من السير الذاتية!'
                );
            }

            $maxResumes = $subscription->plan->limits['max_resumes'] ?? 1;

            return Response::deny(
                "لا يمكنك نسخ المزيد من السير الذاتية. الحد الأقصى: {$maxResumes}"
            );
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can export the resume.
     */
    public function export(User $user, Resume $resume): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك تصدير سيرة ذاتية لا تملكها');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can export without watermark.
     */
    public function exportWithoutWatermark(User $user, Resume $resume): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك تصدير سيرة ذاتية لا تملكها');
        }

        // Check subscription for watermark removal
        if (!$user->canRemoveWatermark()) {
            return Response::deny(
                'يجب الاشتراك في خطة مدفوعة لإزالة العلامة المائية من التصدير'
            );
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can publish/unpublish the resume.
     */
    public function publish(User $user, Resume $resume): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك نشر سيرة ذاتية لا تملكها');
        }

        // Check if user has active subscription to publish
        if (!$user->hasActiveSubscription() && !$resume->is_public) {
            return Response::deny(
                'يجب الاشتراك في إحدى الخطط لنشر السيرة الذاتية علناً'
            );
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can change the template.
     */
    public function changeTemplate(User $user, Resume $resume): bool
    {
        // Only the owner can change template
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can customize the resume.
     */
    public function customize(User $user, Resume $resume): bool
    {
        // Only the owner can customize
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can add sections to the resume.
     */
    public function addSection(User $user, Resume $resume): bool
    {
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can share the resume.
     */
    public function share(User $user, Resume $resume): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك مشاركة سيرة ذاتية لا تملكها');
        }

        // Premium feature - requires active subscription
        if (!$user->hasActiveSubscription()) {
            return Response::deny(
                'مشاركة السير الذاتية متاحة للمشتركين فقط'
            );
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can download the resume as different formats.
     */
    public function downloadAs(User $user, Resume $resume, string $format): Response
    {
        // Must be the owner
        if ($user->id !== $resume->user_id) {
            return Response::deny('لا يمكنك تحميل سيرة ذاتية لا تملكها');
        }

        // Check format availability based on subscription
        $subscription = $user->activeSubscription;

        if (!$subscription) {
            // Free users can only download PDF with watermark
            if ($format !== 'pdf') {
                return Response::deny(
                    'يجب الاشتراك لتحميل السيرة الذاتية بصيغة ' . strtoupper($format)
                );
            }

            return Response::allow();
        }

        // Check allowed formats in subscription plan
        $allowedFormats = $subscription->plan->limits['export_formats'] ?? ['pdf'];

        if (!in_array($format, $allowedFormats)) {
            return Response::deny(
                "صيغة {$format} غير متاحة في خطتك الحالية. قم بالترقية للحصول على المزيد من الصيغ"
            );
        }

        return Response::allow();
    }
}
