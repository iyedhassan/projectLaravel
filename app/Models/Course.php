<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

     protected $fillable = [
        'title', 'slug', 'category', 'difficulty', 'trainer_id', 'description', 'video_url', 'resource_url'
    ];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    
    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
