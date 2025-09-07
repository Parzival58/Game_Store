<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'rating',
        'review',
        'is_positive', // true = recommended, false = not recommended
    ];

    // Cast fields to proper types
    protected $casts = [
        'is_positive' => 'integer',
        'rating'      => 'integer',
    ];

    /**
     * Accessor to use 'recommended' in Blade
     */
    public function getRecommendedAttribute()
    {
        return $this->is_positive;
    }

    /**
     * The user who wrote this review.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The game this review belongs to.
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
