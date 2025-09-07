<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Game;
use App\Models\BugReport;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with users, games, and bug reports.
     */
    public function index()
    {
        $users = User::all();
        $games = Game::all();
        $bugReports = BugReport::with(['user', 'game', 'developer'])->latest()->get();

        return view('dashboard.admin.admin', compact('users', 'games', 'bugReports'));
    }

    /**
     * Toggle the "featured" status of a game.
     */
    public function toggleFeatured($gameId)
    {
        $game = Game::findOrFail($gameId);
        $game->is_featured = !$game->is_featured;
        $game->save();

        return redirect()->back();
    }
}
