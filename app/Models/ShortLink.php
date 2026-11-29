<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortLink extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'target_url',
        'clicks',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}

