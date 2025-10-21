<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'country',
        'city',
        'address',
        'linkedin_url',
        'website_url',
        'avatar',
        'bio',
        'social_links',
        'language',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    // ==================== Relationships ====================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ==================== Helper Methods ====================

    public function getFullAddressAttribute(): ?string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->country,
        ]);

        return !empty($parts) ? implode(', ', $parts) : null;
    }

    public function getSocialLink(string $platform): ?string
    {
        return $this->social_links[$platform] ?? null;
    }

    public function setSocialLink(string $platform, string $url): void
    {
        $links = $this->social_links ?? [];
        $links[$platform] = $url;
        $this->social_links = $links;
        $this->save();
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        if ($this->user->avatar) {
            return $this->user->avatar;
        }

        return asset('images/default-avatar.png');
    }
}
