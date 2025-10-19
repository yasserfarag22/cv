<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CV extends Model
{
    use SoftDeletes;

    protected $table = 'cvs';

    protected $fillable = [
        'user_id',
        'template_id',
        'title',
        'slug',
        'is_ats_friendly',
        'status',
        'published_at',
    ];

    protected $casts = [
        'is_ats_friendly' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $with = ['template'];

    // Relationships - حدد cv_id صراحة في كل العلاقات
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id', 'id');
    }

    public function personalInfo(): HasOne
    {
        return $this->hasOne(PersonalInfo::class, 'cv_id', 'id');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class, 'cv_id', 'id')
            ->orderBy('order')
            ->orderBy('start_date', 'desc');
    }

    public function experiences(): HasMany
    {
        // تأكد: هل الموديل اسمه WorkExperience ولا Experience؟
        return $this->hasMany(WorkExperience::class, 'cv_id', 'id')
            ->orderBy('order')
            ->orderBy('start_date', 'desc');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class, 'cv_id', 'id')
            ->orderBy('order');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class, 'cv_id', 'id')
            ->orderBy('order')
            ->orderBy('issue_date', 'desc');
    }

    public function languages(): HasMany
    {
        return $this->hasMany(Language::class, 'cv_id', 'id')
            ->orderBy('order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'cv_id', 'id')
            ->orderBy('order')
            ->orderBy('start_date', 'desc');
    }

    public function references(): HasMany
    {
        return $this->hasMany(Reference::class, 'cv_id', 'id')
            ->orderBy('order');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    public function scopeAtsFriendly($query)
    {
        return $query->where('is_ats_friendly', true);
    }

    // Methods
    public function publish()
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function unpublish()
    {
        $this->update([
            'status' => 'draft',
            'published_at' => null,
        ]);
    }

    public function archive()
    {
        $this->update([
            'status' => 'archived',
        ]);
    }

    public function isComplete(): bool
    {
        return $this->personalInfo !== null &&
            $this->educations()->count() > 0 &&
            $this->experiences()->count() > 0 &&
            $this->skills()->count() > 0;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Auto-generate slug when creating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($cv) {
            if (empty($cv->slug)) {
                $cv->slug = Str::slug($cv->title) . '-' . Str::random(8);
            }
        });
    }
}
