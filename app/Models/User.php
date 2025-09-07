<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Game;
use App\Models\Wishlist;
use App\Models\Purchase;
use App\Models\Review;
use Illuminate\Notifications\Notification;

/**
 * Class User
 *
 * @package App\Models
 *
 * @method void notify(Notification $notification) Send the given notification.
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable; // Enables notify() at runtime

    /**
     * Dummy method for IDE autocomplete only.
     * Laravel's Notifiable trait provides the actual implementation.
     *
     * @param Notification $notification
     */
    public function notify(Notification $notification) {}

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Games created by this user (if user is a developer).
     */
    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'developer_id');
    }

    /**
     * Wishlist entries (pivot rows).
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Games this user has wishlisted.
     */
    public function wishlistGames(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'wishlists', 'user_id', 'game_id')
                    ->withTimestamps();
    }

    /**
     * Reviews written by this user.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Purchases made by this user.
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'user_id', 'id');
    }

    /**
     * Games this user owns (completed purchases).
     */
    public function ownedGames(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'purchases', 'user_id', 'game_id')
                    ->withPivot('amount', 'status', 'created_at', 'updated_at')
                    ->wherePivot('status', 'paid');
    }

    /**
     * Notifications (handled via Notifiable trait)
     * - Database notifications stored automatically
     * - Broadcast notifications can be received via Echo
     */
}
