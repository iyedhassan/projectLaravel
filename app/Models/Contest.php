<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'platform',
        'link',
        'start_time',
        'duration_minutes',
        'is_upcoming',
        'type',
        'rating_change',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // Ensure start_time is treated as a Carbon instance
        'start_time' => 'datetime',
        'is_upcoming' => 'boolean',
    ];
}
