<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    protected $fillable = [
        'cv_id',
        'skill_name',
        'proficiency_level',
        'category',
        'years_of_experience',
        'order',
    ];

    public function cv(): BelongsTo
    {
        return $this->belongsTo(CV::class, 'cv_id', 'id');
    }

    public function getProficiencyPercentageAttribute(): int
    {
        return match($this->proficiency_level) {
            'beginner' => 25,
            'intermediate' => 50,
            'advanced' => 75,
            'expert' => 100,
            default => 50,
        };
    }
}
