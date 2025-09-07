<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    // Show all games for developer
    public function index()
    {
        $games = Game::where('developer_id', Auth::id())->get();
        return view('developer.developer', compact('games'));
    }

    // Show the release/create game form
    public function create()
    {
        return view('developer.games.create');
    }

    // Store the new game
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required_if:is_free,0|numeric',
            'image' => 'nullable|image|max:2048',
            'discount_percent' => 'nullable|integer|min:1|max:99',
            'sale_duration' => 'nullable|integer|min:1',
            'minimum_requirements' => 'nullable|string',
            'recommended_requirements' => 'nullable|string',
            'screenshots.*' => 'nullable|image|max:2048',
        ]);

        $data['developer_id'] = Auth::id();
        $data['is_free'] = $request->has('is_free') ? 1 : 0;

        if($data['is_free']){
            $data['price'] = 0;
        }

        // Main image
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('games','public');
        }

        // Screenshots
        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $file) {
                $screenshots[] = $file->store('screenshots','public');
            }
            $data['screenshots'] = $screenshots;
        }

        // Handle optional sale info
        if ($request->filled('discount_percent') && $request->filled('sale_duration')) {
            $discountPercent = (int) $request->discount_percent;
            $saleDuration = (int) $request->sale_duration;

            $data['discount_percent'] = $discountPercent;
            $data['sale_price'] = $data['price'] * (1 - $discountPercent / 100);
            $data['sale_ends_at'] = now()->addDays($saleDuration);
        }

        $game = Game::create($data);

        // Notify users if game is on sale at creation
        if ($game->discount_percent && $game->sale_price) {
            $users = $game->wishlisters()->with('user')->get()->pluck('user');
            foreach ($users as $user) {
                $user->notify(new \App\Notifications\GameOnSale($game));
            }
        }

        return redirect()->route('developer.dashboard')->with('success', 'Game released successfully!');
    }

    // Show edit form
    public function edit(Game $game)
    {
        return view('developer.developer-games-edit', compact('game'));
    }

    // Update the game
    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required_if:is_free,0|numeric',
            'image' => 'nullable|image|max:2048',
            'discount_percent' => 'nullable|integer|min:1|max:99',
            'sale_duration' => 'nullable|integer|min:1',
            'minimum_requirements' => 'nullable|string',
            'recommended_requirements' => 'nullable|string',
            'screenshots.*' => 'nullable|image|max:2048',
        ]);

        $data['is_free'] = $request->has('is_free') ? 1 : 0;
        if($data['is_free']){
            $data['price'] = 0;
        }

        // Main image
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('games','public');
        }

        // Screenshots – merge with existing ones
        $existingScreenshots = $game->screenshots ?? [];
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $file) {
                $existingScreenshots[] = $file->store('screenshots','public');
            }
        }
        $data['screenshots'] = $existingScreenshots;

        // Handle sale info
        if ($request->filled('discount_percent') && $request->filled('sale_duration')) {
            $discountPercent = (int) $request->discount_percent;
            $saleDuration = (int) $request->sale_duration;

            $data['sale_price'] = $data['price'] * (1 - $discountPercent / 100);
            $data['sale_ends_at'] = now()->addDays($saleDuration);
        } else {
            $data['sale_price'] = null;
            $data['discount_percent'] = null;
            $data['sale_ends_at'] = null;
        }

        // Check if game just went on sale
        $wasOnSale = $game->getOriginal('discount_percent') && $game->sale_price;
        $game->update($data);

        if ((!$wasOnSale) && $game->discount_percent && $game->sale_price) {
            $users = $game->wishlisters()->with('user')->get()->pluck('user');
            foreach ($users as $user) {
                $user->notify(new \App\Notifications\GameOnSale($game));
            }
        }

        return redirect()->route('developer.dashboard')->with('success', 'Game updated successfully!');
    }

    // Delete a game
    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('developer.dashboard')->with('success', 'Game deleted successfully!');
    }

    // Optional: Apply Sale separately via route
    public function applySale(Request $request, Game $game)
    {
        $data = $request->validate([
            'discount_percent' => 'required|integer|min:1|max:99',
            'sale_duration' => 'required|integer|min:1',
        ]);

        $discountPercent = (int) $data['discount_percent'];
        $saleDuration = (int) $data['sale_duration'];

        $game->update([
            'discount_percent' => $discountPercent,
            'sale_price' => $game->price * (1 - $discountPercent/100),
            'sale_ends_at' => now()->addDays($saleDuration),
        ]);

        // Notify wishlist users about sale
        $users = $game->wishlisters()->with('user')->get()->pluck('user');
        foreach ($users as $user) {
            $user->notify(new \App\Notifications\GameOnSale($game));
        }

        return redirect()->route('developer.dashboard')->with('success', 'Sale applied successfully!');
    }
}
