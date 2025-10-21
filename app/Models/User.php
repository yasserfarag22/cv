<?php

namespace App\Models;

use App\Traits\HasSubscriptionFeatures;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasSubscriptionFeatures;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================== Relationships ====================

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // ==================== Helper Methods ====================

    public function canAccessTemplate(Template $template): bool
    {
        if (!$template->is_premium) {
            return true;
        }

        return $this->hasActiveSubscription();
    }

    public function getCurrentPlanName(): string
    {
        $subscription = $this->activeSubscription;
        return $subscription ? $subscription->plan->name : 'مجاني';
    }

    // Alias for consistency
    public function getPlanName(): string
    {
        return $this->getCurrentPlanName();
    }

    public function getAiWordsLimit(): int
    {
        $subscription = $this->activeSubscription;

        if (!$subscription) {
            return 0;
        }

        return $subscription->plan->limits['ai_words_limit'] ?? 0;
    }

    // ==================== Boot Method ====================

    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            // Auto-create profile when user is created
            if (!$user->profile) {
                $user->profile()->create([
                    'language' => 'ar',
                    'timezone' => 'Africa/Cairo',
                ]);
            }
        });
    }
}
