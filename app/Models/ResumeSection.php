<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ResumeSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'resume_id',
        'section_type',
        'sectionable_id',
        'sectionable_type',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // ==================== Relationships ====================

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    public function sectionable(): MorphTo
    {
        return $this->morphTo();
    }

    // ==================== Helper Methods ====================

    public function getTypeLabelAttribute(): string
    {
        return match($this->section_type) {
            'personal_info' => 'المعلومات الشخصية',
            'experience' => 'الخبرة العملية',
            'education' => 'التعليم',
            'skill' => 'المهارات',
            'language' => 'اللغات',
            'certificate' => 'الشهادات',
            default => $this->section_type,
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->section_type) {
            'personal_info' => 'user',
            'experience' => 'briefcase',
            'education' => 'graduation-cap',
            'skill' => 'star',
            'language' => 'globe',
            'certificate' => 'award',
            default => 'file',
        };
    }

    public function moveUp(): bool
    {
        $previousSection = self::where('resume_id', $this->resume_id)
            ->where('sort_order', '<', $this->sort_order)
            ->orderByDesc('sort_order')
            ->first();

        if (!$previousSection) {
            return false;
        }

        $tempOrder = $this->sort_order;
        $this->sort_order = $previousSection->sort_order;
        $previousSection->sort_order = $tempOrder;

        $this->save();
        $previousSection->save();

        return true;
    }

    public function moveDown(): bool
    {
        $nextSection = self::where('resume_id', $this->resume_id)
            ->where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order')
            ->first();

        if (!$nextSection) {
            return false;
        }

        $tempOrder = $this->sort_order;
        $this->sort_order = $nextSection->sort_order;
        $nextSection->sort_order = $tempOrder;

        $this->save();
        $nextSection->save();

        return true;
    }

    public function toggleVisibility(): bool
    {
        return $this->update(['is_visible' => !$this->is_visible]);
    }
}
