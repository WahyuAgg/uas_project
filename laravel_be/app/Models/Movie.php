<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'release_year',
        'poster_path',
        'director',
        'duration',
        'average_rating',
    ];

    public function genres()
    {
        return $this->belongsToMany(Genre::class)->withTimestamps();
    }

    // Relasi ke Review (one-to-many)
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getCalculatedAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating'), 2);
    }

    /**
     * Relasi ke User yang memfavoritkan movie ini (many-to-many melalui favorites)
     */
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withPivot('notes')
            ->withTimestamps();
    }

    /**
     * Relasi ke WatchHistory (one-to-many)
     */
    public function watchHistories()
    {
        return $this->hasMany(WatchHistory::class);
    }
}
