<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    // Define fillable properties if you plan to use mass assignment
    protected $fillable = [
        'title',
        'speaker',
        'location',
        'date_scheduled',
        'time_scheduled',
        'is_live',
        'topic',
        'image_url',
    ];

    // Ensure the boolean field is cast correctly
    protected $casts = [
        'is_live' => 'boolean',
    ];
}
