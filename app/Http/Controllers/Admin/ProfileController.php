<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show admin profile page
     */
    public function index()
    {
        $admin = Auth::user();

        // Admin stats (customize as needed)
        $totalUsers = \App\Models\User::count();
        $totalDevelopers = \App\Models\User::where('role', 'developer')->count();
        $totalGames = \App\Models\Game::count();
        $totalReports = \App\Models\BugReport::count();

        return view('dashboard.admin.profile', compact(
            'admin', 'totalUsers', 'totalDevelopers', 'totalGames', 'totalReports'
        ));
    }

    /**
     * Show edit form
     */
    public function edit()
    {
        $admin = Auth::user();
        return view('dashboard.admin.profile-edit', compact('admin'));
    }

    /**
     * Update admin profile
     */
    public function update(Request $request)
    {
        $admin = Auth::user();

        // Validation
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $admin->id,
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Update avatar if uploaded
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($admin->avatar && Storage::exists('public/' . $admin->avatar)) {
                Storage::delete('public/' . $admin->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = $path;
        }

        // Update other fields
        $admin->username = $request->username;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->location = $request->location;

        $admin->save();

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }
}
