<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $featuredGames = Game::where('is_featured', true)->get();
        $normalGames = Game::where('is_featured', false)->get();

        return view('dashboard.user.user', compact('featuredGames', 'normalGames'));
    }
}
