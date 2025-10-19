<?php

// app/Models/Template.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'preview_image',
        'is_ats_friendly',
        'is_premium',
        'category',
        'html_structure',
        'css_styles',
        'is_active',
    ];

    protected $casts = [
        'is_ats_friendly' => 'boolean',
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function cvs(): HasMany
    {
        return $this->hasMany(CV::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
