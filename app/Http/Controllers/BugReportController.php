<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BugReport;
use App\Models\Game;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BugReportController extends Controller
{
    /**
     * Show the bug report form for users.
     */
    public function create()
    {
        $games = Game::all();
        return view('bug.create', compact('games'));
    }

    /**
     * Store a new bug report submitted by a user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'game_id' => 'nullable|exists:games,id',
        ]);

        BugReport::create([
            'user_id' => Auth::id(),
            'game_id' => $request->game_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Bug report submitted successfully!');
    }

    /**
     * Admin: View all bug reports.
     */
    public function index()
    {
        // Fetch all bug reports with related user, game, and assigned developer
        $bugReports = BugReport::with(['user', 'game', 'developer'])->latest()->get();

        // Get all developers for assignment dropdown
        $developers = User::where('role', 'developer')->get();

        return view('dashboard.admin.bug.index', compact('bugReports', 'developers'));
    }

    /**
     * Admin: Assign a bug to a developer.
     */
    public function assign(Request $request, BugReport $bug)
    {
        $request->validate([
            'developer_id' => 'nullable|exists:users,id',
        ]);

        $bug->update([
            'developer_id' => $request->developer_id,
            'status' => $request->developer_id ? 'assigned' : $bug->status,
        ]);

        return redirect()->back()->with('success', 'Bug assigned successfully!');
    }

    /**
     * Admin: Mark a bug as resolved.
     */
    public function resolve(BugReport $bug)
    {
        $bug->update([
            'status' => 'resolved',
        ]);

        return redirect()->back()->with('success', 'Bug marked as resolved!');
    }
}
