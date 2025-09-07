@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-8">

    <header class="mb-8">
        <h1 class="text-3xl font-bold text-indigo-400">All Users</h1>
        <p class="text-gray-400 text-sm">Manage registered users</p>
    </header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($users as $user)
            <div class="bg-gray-800 p-4 rounded-lg shadow text-center">
                <h5 class="text-white font-bold">{{ $user->name }}</h5>
                <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                <p class="text-gray-300 text-xs mt-1">Role: {{ ucfirst($user->role) }}</p>
            </div>
        @empty
            <p class="text-gray-400 col-span-full">No users found.</p>
        @endforelse
    </div>

</div>
@endsection
