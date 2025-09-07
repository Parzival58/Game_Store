<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all wishlisted games with pivot data
        $wishlistedGames = $user->wishlistGames()->withPivot('created_at')->get();

        // Get all games the user owns (completed purchases)
        $ownedGameIds = $user->ownedGames()->pluck('games.id')->toArray();

        // Remove owned games from wishlist collection
        $wishlistedGames = $wishlistedGames->reject(function ($game) use ($ownedGameIds) {
            return in_array($game->id, $ownedGameIds);
        });

        // OPTIONAL: Clean wishlist table automatically
        foreach ($ownedGameIds as $gameId) {
            $user->wishlistGames()->detach($gameId);
        }

        return view('dashboard.user.wishlist', compact('wishlistedGames'));
    }

    // Toggle wishlist (add/remove)
    public function toggle($gameId, Request $request)
    {
        $user = Auth::user();

        // Toggle the game in wishlist
        $user->wishlistGames()->toggle($gameId);

        // Check current status
        $inWishlist = $user->wishlistGames()->where('game_id', $gameId)->exists();

        // If AJAX/JS fetch → return JSON
        if ($request->expectsJson()) {
            return response()->json([
                'status' => $inWishlist ? 'added' : 'removed',
                'game_id' => $gameId,
            ]);
        }

        // Otherwise fallback to redirect
        return back()->with('success', 'Wishlist updated!');
    }
}
