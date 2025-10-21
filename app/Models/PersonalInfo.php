<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class PersonalInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'country',
        'city',
        'address',
        'postal_code',
        'date_of_birth',
        'nationality',
        'linkedin_url',
        'website_url',
        'github_url',
        'portfolio_url',
        'photo',
        'social_links',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'date_of_birth' => 'date',
        ];
    }

    // ==================== Relationships ====================

    public function resumeSection(): MorphOne
    {
        return $this->morphOne(ResumeSection::class, 'sectionable');
    }

    // ==================== Helper Methods ====================

    public function getFullAddressAttribute(): ?string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->country,
            $this->postal_code,
        ]);

        return !empty($parts) ? implode(', ', $parts) : null;
    }

    public function getLocationAttribute(): ?string
    {
        $parts = array_filter([
            $this->city,
            $this->country,
        ]);

        return !empty($parts) ? implode(', ', $parts) : null;
    }

    public function getAgeAttribute(): ?int
    {
        if (!$this->date_of_birth) {
            return null;
        }

        return $this->date_of_birth->age;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }

        return asset('storage/' . $this->photo);
    }

    public function getSocialLink(string $platform): ?string
    {
        return $this->social_links[$platform] ?? null;
    }

    public function hasSocialLinks(): bool
    {
        return !empty($this->social_links) && count($this->social_links) > 0;
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->full_name);
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_substr($word, 0, 1);
        }

        return mb_strtoupper($initials);
    }
}
