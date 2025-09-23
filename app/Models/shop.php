<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = ['name','type','distance','image_path'];

    // relationships
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // computed attribute for average rating (1 decimal)
    public function getAverageRatingAttribute()
    {
        $avg = $this->comments()->avg('rating');
        return $avg ? round($avg, 1) : 0;
    }

    public function ratings()
{
    return $this->hasMany(Rating::class);
}

public function averageRating()
{
    return $this->ratings()->avg('rating') ?? 0;
}
}