<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'billing_period',
        'stripe_price_id',
        'features',
        'limits',
        'is_active',
        'trial_days',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'features' => 'array',
            'limits' => 'array',
            'is_active' => 'boolean',
            'trial_days' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    // ==================== Relationships ====================

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->subscriptions()->where('status', 'active');
    }

    // ==================== Helper Methods ====================

    public function isFree(): bool
    {
        return $this->price == 0;
    }

    public function isPremium(): bool
    {
        return !$this->isFree();
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->isFree()) {
            return 'مجاناً';
        }

        $period = $this->billing_period === 'monthly' ? 'شهر' : 'سنة';
        return '$' . number_format($this->price, 2) . ' / ' . $period;
    }

    public function getLimit(string $key, $default = null)
    {
        return $this->limits[$key] ?? $default;
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features);
    }

    public function canCreateResumes(int $count): bool
    {
        $maxResumes = $this->getLimit('max_resumes', 1);
        return $count < $maxResumes;
    }

    public function getSubscribersCountAttribute(): int
    {
        return $this->activeSubscriptions()->count();
    }

    // ==================== Scopes ====================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->where('price', 0);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('price', '>', 0);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->withCount('activeSubscriptions')
            ->orderByDesc('active_subscriptions_count');
    }
}
