<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WatchHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'movie_id',
        'watched_at',
        'watch_duration',
        'completed',
    ];

    protected $casts = [
        'watched_at' => 'datetime',
        'completed' => 'boolean',
    ];

    /**
     * Relasi ke User (many-to-one)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Movie (many-to-one)
     */
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
