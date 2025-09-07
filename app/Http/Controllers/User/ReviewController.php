<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store or update a review for a game.
     */
    public function store(Request $request, Game $game)
    {
        $user = Auth::user();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'is_positive' => 'required|boolean',
        ]);

        // Update or create review
        Review::updateOrCreate(
            ['user_id' => $user->id, 'game_id' => $game->id],
            [
                'rating' => $request->rating,
                'review' => $request->review,
                'is_positive' => $request->is_positive
            ]
        );

        return redirect()->back()->with('success', 'Your review has been submitted.');
    }

    /**
     * Show all reviews for a game.
     */
    public function index(Game $game)
    {
        $reviews = $game->reviews()->with('user')->latest()->get();

        return view('dashboard.user.reviews', compact('game', 'reviews'));
    }
}
