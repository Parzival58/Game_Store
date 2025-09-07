<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'is_featured',
        'price',
        'image',
        'developer_id',
        'is_free',
        'release_date', // release date
        'sale_price', // for sales
        'discount_percent', // for sales
        'sale_ends_at', // for sales
        'minimum_requirements', // new
        'recommended_requirements', // new
        'screenshots', // new (JSON)
    ];

    protected $casts = [
        'release_date' => 'date',
        'sale_ends_at' => 'datetime',
        'screenshots' => 'array', // cast JSON to array
    ];

    /**
     * Developer of the game.
     */
    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    /**
     * Users who have wishlisted this game.
     */
    public function wishlisters(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists', 'game_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Reviews of the game.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Purchases of the game.
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Optional helper for Steam-style review summary.
     */
    public function reviewsSummary(): ?string
    {
        $total = $this->reviews()->count();
        $positive = $this->reviews()->where('is_positive', true)->count();
        return $total > 0 ? round(($positive / $total) * 100) . '% Positive' : null;
    }

    /**
     * Average rating helper.
     */
    public function averageRating(): float
    {
        return (float) ($this->reviews()->avg('rating') ?? 0);
    }

    /**
     * Total sales (number of purchases).
     */
    public function totalSales(): int
    {
        return $this->purchases()->count();
    }

    /**
     * Total revenue (sales × current price).
     */
    public function totalRevenue(): float
    {
        return $this->totalSales() * $this->currentPrice();
    }

    /**
     * Wishlist count.
     */
    public function wishlistCount(): int
    {
        return $this->wishlisters()->count();
    }

    /**
     * Monthly sales stats (returns array with year-month, sales count, and revenue).
     */
    public function monthlySales(): array
    {
        return $this->purchases()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw("COUNT(*) as sales"),
                DB::raw("COUNT(*) * {$this->currentPrice()} as revenue")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('sales', 'month')
            ->map(function ($sales, $month) {
                return [
                    'month' => $month,
                    'sales' => $sales,
                    'revenue' => $sales * $this->currentPrice(),
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Get the current price of the game (considers sale).
     */
    public function currentPrice(): float
    {
        if ($this->sale_price && $this->sale_ends_at && now()->lt($this->sale_ends_at)) {
            return (float) $this->sale_price;
        }

        return (float) $this->price;
    }

    /**
     * Check if the game is currently on sale.
     */
    public function isOnSale(): bool
    {
        return $this->sale_price && $this->sale_ends_at && now()->lt($this->sale_ends_at);
    }
}
