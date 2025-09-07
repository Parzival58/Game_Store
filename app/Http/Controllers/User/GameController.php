<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    /**
     * Show a single game page for authenticated users
     */
    public function show(Game $game)
    {
        // Eager load developer
        $game->load('developer');

        // Check if game already in wishlist
        $inWishlist = false;
        if (Auth::check()) {
            $inWishlist = Wishlist::where('user_id', Auth::id())
                ->where('game_id', $game->id)
                ->exists();
        }

        return view('dashboard.user.user-game-show', compact('game', 'inWishlist'));
    }

    /**
     * Show a single game page for public access (guests)
     */
    public function showPublic(Game $game)
    {
        // Eager load developer
        $game->load('developer');

        // Public view does not check wishlist
        $inWishlist = false;

        return view('dashboard.user.user-game-show', compact('game', 'inWishlist'));
    }

    /**
     * List all games (store page)
     */
    public function index()
    {
        $games = Game::orderBy('created_at', 'desc')->paginate(12);
        return view('dashboard.user.user-games', compact('games'));
    }

    /**
     * Search games (AJAX)
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $games = Game::where('title', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'title', 'price', 'image']);
        return response()->json($games);
    }

    /**
     * Live search (AJAX)
     */
    public function liveSearch(Request $request)
    {
        $query = $request->input('query');
        if (!$query) {
            return response()->json([]);
        }

        $games = Game::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->take(5)
            ->get(['id', 'title', 'price', 'image']);

        return response()->json($games);
    }

    /**
     * Toggle wishlist (AJAX)
     */
    public function toggleWishlist($gameId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Login required'], 401);
        }

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('game_id', $gameId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'game_id' => $gameId
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}
