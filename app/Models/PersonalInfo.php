<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalInfo extends Model
{
    protected $fillable = [
        'cv_id',
        'full_name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'postal_code',
        'linkedin',
        'github',
        'website',
        'portfolio',
        'profile_image',
        'professional_summary',
        'job_title',
    ];

    public function cv(): BelongsTo
    {
        return $this->belongsTo(CV::class, 'cv_id', 'id');
    }
}
