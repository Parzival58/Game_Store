<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * List notifications
     * Returns JSON if requested (for Alpine.js topbar)
     * Otherwise renders full notifications page
     */
    public function index(Request $request)
    {
        // Latest 4 for dropdown
        $latestNotifications = Auth::user()->notifications()
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'message' => $notif->data['message'] ?? '',
                    'read' => $notif->read_at !== null,
                    'created_at' => $notif->created_at->diffForHumans(),
                ];
            });

        if ($request->wantsJson()) {
            return response()->json($latestNotifications);
        }

        // Full notifications page
        $allNotifications = Auth::user()->notifications()->latest()->get();
        return view('dashboard.user.notifications', compact('allNotifications'));
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return response()->json(['status' => 'success']);
    }
}
