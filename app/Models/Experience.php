<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Carbon\Carbon;



class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_title',
        'company',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'achievements',
        'employment_type',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'achievements' => 'array',
        ];
    }

    public function resumeSection(): MorphOne
    {
        return $this->morphOne(ResumeSection::class, 'sectionable');
    }

    public function getDurationAttribute(): string
    {
        $start = Carbon::parse($this->start_date);
        $end = $this->is_current ? now() : Carbon::parse($this->end_date);

        $years = $start->diffInYears($end);
        $months = $start->copy()->addYears($years)->diffInMonths($end);

        $duration = [];
        if ($years > 0) {
            $duration[] = $years . ($years == 1 ? ' سنة' : ' سنوات');
        }
        if ($months > 0) {
            $duration[] = $months . ($months == 1 ? ' شهر' : ' أشهر');
        }

        return !empty($duration) ? implode(' و ', $duration) : 'أقل من شهر';
    }

    public function getFormattedDateRangeAttribute(): string
    {
        $start = $this->start_date->translatedFormat('M Y');
        $end = $this->is_current ? 'حتى الآن' : $this->end_date->translatedFormat('M Y');

        return "$start - $end";
    }

    public function getEmploymentTypeLabelAttribute(): ?string
    {
        return match($this->employment_type) {
            'full_time' => 'دوام كامل',
            'part_time' => 'دوام جزئي',
            'contract' => 'عقد',
            'freelance' => 'عمل حر',
            'internship' => 'تدريب',
            default => $this->employment_type,
        };
    }

    public function getTotalMonthsAttribute(): int
    {
        $start = Carbon::parse($this->start_date);
        $end = $this->is_current ? now() : Carbon::parse($this->end_date);

        return $start->diffInMonths($end);
    }
}
