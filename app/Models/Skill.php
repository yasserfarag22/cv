<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'percentage',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'integer',
        ];
    }

    public function resumeSection(): MorphOne
    {
        return $this->morphOne(ResumeSection::class, 'sectionable');
    }

    public function getLevelLabelAttribute(): string
    {
        return match($this->level) {
            'beginner' => 'مبتدئ',
            'intermediate' => 'متوسط',
            'advanced' => 'متقدم',
            'expert' => 'خبير',
            default => $this->level,
        };
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'technical' => 'تقنية',
            'soft' => 'شخصية',
            'language' => 'لغوية',
            'other' => 'أخرى',
            default => $this->category,
        };
    }

    public function getPercentageOrDefaultAttribute(): int
    {
        if ($this->percentage) {
            return $this->percentage;
        }

        return match($this->level) {
            'beginner' => 25,
            'intermediate' => 50,
            'advanced' => 75,
            'expert' => 95,
            default => 50,
        };
    }

    public function getLevelColorAttribute(): string
    {
        return match($this->level) {
            'beginner' => 'red',
            'intermediate' => 'yellow',
            'advanced' => 'blue',
            'expert' => 'green',
            default => 'gray',
        };
    }
}
