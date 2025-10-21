<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;

class Education extends Model
{
    use HasFactory;

    protected $fillable = [
        'degree',
        'field_of_study',
        'institution',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'grade',
        'description',
        'activities',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'activities' => 'array',
        ];
    }

    public function resumeSection(): MorphOne
    {
        return $this->morphOne(ResumeSection::class, 'sectionable');
    }

    public function getFormattedDateRangeAttribute(): string
    {
        $start = $this->start_date->format('Y');
        $end = $this->is_current ? 'حتى الآن' : $this->end_date->format('Y');

        return "$start - $end";
    }

    public function getFullTitleAttribute(): string
    {
        return "{$this->degree} في {$this->field_of_study}";
    }

    public function getYearsAttribute(): int
    {
        $start = Carbon::parse($this->start_date);
        $end = $this->is_current ? now() : Carbon::parse($this->end_date);

        return $start->diffInYears($end);
    }
}
