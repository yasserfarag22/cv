<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Resume extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'job_title',
        'summary',
        'customization',
        'views_count',
        'last_exported_at',
        'is_public',
        'slug',
    ];

    protected function casts(): array
    {
        return [
            'customization' => 'array',
            'is_public' => 'boolean',
            'last_exported_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    // ==================== Boot ====================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($resume) {
            if (!$resume->slug) {
                $resume->slug = Str::slug($resume->title . '-' . Str::random(6));
            }
        });

        static::deleting(function ($resume) {
            // Delete all sections when resume is deleted
            $resume->sections()->each(function ($section) {
                $section->sectionable()->delete();
                $section->delete();
            });
        });
    }

    // ==================== Relationships ====================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ResumeSection::class)->orderBy('sort_order');
    }

    // ==================== Section Helpers ====================

    public function getPersonalInfo()
    {
        return $this->sections()
            ->where('section_type', 'personal_info')
            ->first()?->sectionable;
    }

    public function getExperiences()
    {
        return $this->sections()
            ->where('section_type', 'experience')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($section) => $section->sectionable)
            ->filter();
    }

    public function getEducations()
    {
        return $this->sections()
            ->where('section_type', 'education')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($section) => $section->sectionable)
            ->filter();
    }

    public function getSkills()
    {
        return $this->sections()
            ->where('section_type', 'skill')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($section) => $section->sectionable)
            ->filter();
    }

    public function getLanguages()
    {
        return $this->sections()
            ->where('section_type', 'language')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($section) => $section->sectionable)
            ->filter();
    }

    public function getCertificates()
    {
        return $this->sections()
            ->where('section_type', 'certificate')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn($section) => $section->sectionable)
            ->filter();
    }

    // ==================== Helper Methods ====================

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function markAsExported(): void
    {
        $this->update(['last_exported_at' => now()]);
    }

    public function getPublicUrlAttribute(): string
    {
        return route('resume.public', $this->slug);
    }

    public function getCompletionPercentageAttribute(): int
    {
        $totalSections = 6; // personal, experience, education, skills, languages, certificates
        $completedSections = 0;

        if ($this->getPersonalInfo()) $completedSections++;
        if ($this->getExperiences()->isNotEmpty()) $completedSections++;
        if ($this->getEducations()->isNotEmpty()) $completedSections++;
        if ($this->getSkills()->isNotEmpty()) $completedSections++;
        if ($this->getLanguages()->isNotEmpty()) $completedSections++;
        if ($this->getCertificates()->isNotEmpty()) $completedSections++;

        return (int) (($completedSections / $totalSections) * 100);
    }

    public function isComplete(): bool
    {
        return $this->completion_percentage >= 80;
    }

    public function duplicate(): self
    {
        $newResume = $this->replicate();
        $newResume->title = $this->title . ' (نسخة)';
        $newResume->slug = null;
        $newResume->is_public = false;
        $newResume->views_count = 0;
        $newResume->last_exported_at = null;
        $newResume->push();

        // Copy all sections
        foreach ($this->sections as $section) {
            $newSectionable = $section->sectionable->replicate();
            $newSectionable->save();

            ResumeSection::create([
                'resume_id' => $newResume->id,
                'section_type' => $section->section_type,
                'sectionable_id' => $newSectionable->id,
                'sectionable_type' => get_class($newSectionable),
                'sort_order' => $section->sort_order,
                'is_visible' => $section->is_visible,
            ]);
        }

        return $newResume->fresh();
    }

    // ==================== Scopes ====================

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate(Builder $query): Builder
    {
        return $query->where('is_public', false);
    }

    public function scopeComplete(Builder $query): Builder
    {
        return $query->has('sections', '>=', 3);
    }

    public function scopeRecent(Builder $query, int $limit = 10): Builder
    {
        return $query->latest()->limit($limit);
    }

    public function scopePopular(Builder $query, int $limit = 10): Builder
    {
        return $query->orderByDesc('views_count')->limit($limit);
    }
}
