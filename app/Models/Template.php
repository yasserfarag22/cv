<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'thumbnail',
        'category',
        'is_premium',
        'blade_view',
        'styles',
        'settings',
        'is_active',
        'sort_order',
        'downloads_count',
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'styles' => 'array',
            'settings' => 'array',
            'sort_order' => 'integer',
            'downloads_count' => 'integer',
        ];
    }

    // ==================== Relationships ====================

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    // ==================== Helper Methods ====================

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'classic' => 'كلاسيكي',
            'modern' => 'عصري',
            'creative' => 'إبداعي',
            'ats' => 'متوافق مع ATS',
            default => $this->category,
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'classic' => 'blue',
            'modern' => 'purple',
            'creative' => 'pink',
            'ats' => 'green',
            default => 'gray',
        };
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (str_starts_with($this->thumbnail, 'http')) {
            return $this->thumbnail;
        }

        return asset('storage/' . $this->thumbnail);
    }

    public function isFree(): bool
    {
        return !$this->is_premium;
    }

    public function isPremium(): bool
    {
        return $this->is_premium;
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    public function getPopularityScoreAttribute(): float
    {
        // Calculate popularity based on downloads and usage
        $downloadsWeight = 0.7;
        $usageWeight = 0.3;

        $maxDownloads = self::max('downloads_count') ?: 1;
        $maxUsage = self::withCount('resumes')->get()->max('resumes_count') ?: 1;

        $normalizedDownloads = ($this->downloads_count / $maxDownloads) * 100;
        $normalizedUsage = ($this->resumes->count() / $maxUsage) * 100;

        return ($normalizedDownloads * $downloadsWeight) + ($normalizedUsage * $usageWeight);
    }

    // ==================== Scopes ====================

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFree(Builder $query): Builder
    {
        return $query->where('is_premium', false);
    }

    public function scopePremium(Builder $query): Builder
    {
        return $query->where('is_premium', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopePopular(Builder $query, int $limit = 10): Builder
    {
        return $query->orderByDesc('downloads_count')->limit($limit);
    }

    public function scopeRecent(Builder $query, int $limit = 10): Builder
    {
        return $query->latest()->limit($limit);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
