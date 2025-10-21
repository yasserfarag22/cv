<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'proficiency',
    ];

    public function resumeSection(): MorphOne
    {
        return $this->morphOne(ResumeSection::class, 'sectionable');
    }

    public function getProficiencyLabelAttribute(): string
    {
        return match($this->proficiency) {
            'elementary' => 'مبتدئ',
            'limited' => 'محدود',
            'professional' => 'احترافي',
            'full_professional' => 'احترافي كامل',
            'native' => 'لغة أم',
            default => $this->proficiency,
        };
    }

    public function getProficiencyLevelAttribute(): int
    {
        return match($this->proficiency) {
            'elementary' => 1,
            'limited' => 2,
            'professional' => 3,
            'full_professional' => 4,
            'native' => 5,
            default => 1,
        };
    }

    public function getProficiencyPercentageAttribute(): int
    {
        return match($this->proficiency) {
            'elementary' => 20,
            'limited' => 40,
            'professional' => 60,
            'full_professional' => 80,
            'native' => 100,
            default => 50,
        };
    }

    public function getProficiencyColorAttribute(): string
    {
        return match($this->proficiency) {
            'elementary' => 'red',
            'limited' => 'orange',
            'professional' => 'blue',
            'full_professional' => 'green',
            'native' => 'purple',
            default => 'gray',
        };
    }
}
