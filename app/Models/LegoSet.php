<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegoSet extends Model
{
    protected $fillable = [
        'set_num', 'name', 'year', 'num_parts', 'theme', 'sub_theme', 'image_url',
    ];

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function ownedBy()
    {
        return $this->belongsToMany(User::class, 'owned_sets');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->ratings()->avg('value') ?? 0, 1);
    }

    public function getRatingsCountAttribute(): int
    {
        return $this->ratings()->count();
    }
}
