<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class WelcomeController extends Controller
{
    public function index()
    {
        $featuredGames = Game::where('is_featured', 1)->get();
        $normalGames = Game::where('is_featured', 0)->get();

        return view('welcome', compact('featuredGames', 'normalGames'));
    }
}
