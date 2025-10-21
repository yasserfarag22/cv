<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'stripe_id',
        'stripe_status',
        'status',
        'trial_ends_at',
        'current_period_start',
        'current_period_end',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'current_period_start' => 'datetime',
            'current_period_end' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    // ==================== Relationships ====================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // ==================== Status Checks ====================

    public function isActive(): bool
    {
        return $this->status === 'active' &&
            ($this->ends_at === null || $this->ends_at->isFuture());
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial' &&
            $this->trial_ends_at &&
            $this->trial_ends_at->isFuture();
    }

    public function isCanceled(): bool
    {
        return $this->status === 'canceled';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired' ||
            ($this->ends_at && $this->ends_at->isPast());
    }

    public function isValid(): bool
    {
        return $this->isActive() || $this->isOnTrial();
    }

    // ==================== Helper Methods ====================

    public function daysUntilExpiration(): ?int
    {
        if (!$this->ends_at) {
            return null;
        }

        $diff = now()->diffInDays($this->ends_at, false);
        return $diff > 0 ? $diff : 0;
    }

    public function daysUntilTrialEnds(): ?int
    {
        if (!$this->trial_ends_at) {
            return null;
        }

        $diff = now()->diffInDays($this->trial_ends_at, false);
        return $diff > 0 ? $diff : 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active' => 'نشط',
            'trial' => 'تجريبي',
            'canceled' => 'ملغي',
            'expired' => 'منتهي',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'trial' => 'info',
            'canceled' => 'warning',
            'expired' => 'danger',
            default => 'secondary',
        };
    }

    public function renewalDate(): ?Carbon
    {
        return $this->current_period_end;
    }

    public function cancel(): bool
    {
        $this->update([
            'status' => 'canceled',
            'ends_at' => $this->current_period_end ?? now(),
        ]);

        return true;
    }

    public function resume(): bool
    {
        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        $this->update([
            'status' => 'active',
            'ends_at' => null,
        ]);

        return true;
    }

    // ==================== Scopes ====================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeTrial(Builder $query): Builder
    {
        return $query->where('status', 'trial')
            ->where('trial_ends_at', '>', now());
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('status', 'expired')
            ->orWhere(function($q) {
                $q->whereNotNull('ends_at')
                    ->where('ends_at', '<', now());
            });
    }

    public function scopeExpiringSoon(Builder $query, int $days = 7): Builder
    {
        return $query->where('status', 'active')
            ->whereNotNull('ends_at')
            ->whereBetween('ends_at', [now(), now()->addDays($days)]);
    }
}
