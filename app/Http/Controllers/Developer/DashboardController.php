<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Developer Dashboard
    public function index()
    {
        $games = Game::where('developer_id', Auth::id())
            ->withCount(['purchases', 'wishlisters as wishlist_count', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->get();

        // Combined monthly sales
        $developerId = Auth::id();
        $combinedMonthlySales = Purchase::whereHas('game', function ($query) use ($developerId) {
                $query->where('developer_id', $developerId);
            })
            ->join('games', 'purchases.game_id', '=', 'games.id')
            ->select(
                DB::raw("DATE_FORMAT(purchases.created_at, '%Y-%m') as month"),
                DB::raw("COUNT(*) as sales"),
                DB::raw("SUM(games.price) as revenue")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // ✅ Use your existing developer.blade.php
        return view('developer.developer', [
            'games' => $games,
            'combinedMonthlySales' => $combinedMonthlySales,
        ]);
    }

    // Sales Overview
    public function salesOverview()
    {
        $developerId = Auth::id();

        $monthlySales = Purchase::whereHas('game', function ($query) use ($developerId) {
                $query->where('developer_id', $developerId);
            })
            ->join('games', 'purchases.game_id', '=', 'games.id')
            ->select(
                DB::raw("DATE_FORMAT(purchases.created_at, '%Y-%m') as month"),
                DB::raw("COUNT(*) as sales"),
                DB::raw("SUM(games.price) as revenue")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return view('developer.sales-overview', compact('monthlySales'));
    }
}
