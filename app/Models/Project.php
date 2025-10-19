<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'cv_id',
        'project_name',
        'description',
        'technologies_used',
        'project_url',
        'github_url',
        'start_date',
        'end_date',
        'is_ongoing',
        'role',
        'order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_ongoing' => 'boolean',
        'technologies_used' => 'array',
    ];

    public function cv(): BelongsTo
    {
        return $this->belongsTo(CV::class, 'cv_id', 'id');
    }

    public function getDurationAttribute(): ?string
    {
        if (!$this->start_date) {
            return null;
        }

        $start = $this->start_date->format('M Y');
        $end = $this->is_ongoing ? 'Present' : ($this->end_date ? $this->end_date->format('M Y') : null);

        return $end ? "$start - $end" : $start;
    }
}
