<?php

namespace App\Policies;

use App\Models\Template;
use App\Models\User;

class TemplatePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Template $template): bool
    {
        // Everyone can view free templates
        if (!$template->is_premium) {
            return true;
        }

        // Premium templates require subscription
        return $user && $user->hasActiveSubscription();
    }

    /**
     * Determine whether the user can use the template.
     */
    public function use(User $user, Template $template): bool
    {
        return $user->canAccessTemplate($template);
    }

    /**
     * Determine whether the user can download the template.
     */
    public function download(User $user, Template $template): bool
    {
        return $user->canAccessTemplate($template);
    }
}
