<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'movie_id',
        'notes',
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
