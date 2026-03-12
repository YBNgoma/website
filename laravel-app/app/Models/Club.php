<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'badge_icon',
        'description',
        'gallery',
        'teacher_in_charge',
        'status',
        'texture_theme',
        'latest_update',
    ];

    protected $casts = [
        'gallery' => 'array',
        'latest_update' => 'array',
    ];
}
