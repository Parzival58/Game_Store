@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">All Notifications</h1>
    <div class="bg-gray-800 rounded shadow divide-y divide-gray-700">
        @forelse($allNotifications as $notification)
            <div class="px-4 py-3 flex justify-between items-center {{ $notification->read_at ? 'bg-gray-900' : 'bg-gray-800' }}">
                <div>
                    <p>{{ $notification->data['message'] ?? '' }}</p>
                    <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('user.notifications.read', $notification->id) }}">
                        @csrf
                        <button class="text-xs text-indigo-400">Mark as read</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="px-4 py-4 text-gray-400">No notifications yet.</div>
        @endforelse
    </div>
</div>
@endsection
