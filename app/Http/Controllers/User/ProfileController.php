<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Review;   // Review model
use App\Models\Purchase; // Purchase model
use App\Models\Wishlist; // Wishlist model

class ProfileController extends Controller
{
    /**
     * Show the user profile page.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch recent reviews (latest 5) with associated game
        $recentReviews = $user->reviews()
            ->with('game')
            ->latest()
            ->take(5)
            ->get();

        // Fetch recent purchases (latest 5) with associated game
        $recentPurchases = $user->purchases()
            ->with('game')
            ->latest()
            ->take(5)
            ->get();

        // Calculate Other Info
        $gamesOwned = $user->purchases()->count(); // Total games purchased
        $gamesWishlisted = $user->wishlists()->count(); // Total wishlisted games
        $gamesReviewed = $user->reviews()->count(); // Total reviews posted

        // Total spending: sum of all purchased games' price
        $totalSpending = $user->purchases()->with('game')->get()->sum(function($purchase) {
            return $purchase->game->price ?? 0;
        });

        return view('dashboard.user.profile', compact(
            'user',
            'recentReviews',
            'recentPurchases',
            'gamesOwned',
            'gamesWishlisted',
            'gamesReviewed',
            'totalSpending'
        ));
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'       => 'nullable|string|max:20',
            'username'    => 'required|string|max:50|unique:users,username,' . $user->id,
            'password'    => 'nullable|string|min:6|confirmed',
            'address'     => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:5',
            'location'    => 'nullable|string|max:100',
        ]);

        // Update fields
        $user->name        = $request->name;
        $user->email       = $request->email;
        $user->phone       = $request->phone;
        $user->username    = $request->username;
        $user->address     = $request->address;
        $user->blood_group = $request->blood_group;
        $user->location    = $request->location;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the edit profile form.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('dashboard.user.edit-profile', compact('user'));
    }
}
