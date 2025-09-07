@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-8">
    <h1 class="text-3xl font-bold text-indigo-400 mb-6">👥 Manage Users</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($users as $user)
            <div class="bg-gray-800 rounded-xl shadow-md p-6 text-center">
                <h2 class="text-white font-bold">{{ $user->name }}</h2>
                <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                <span class="mt-2 inline-block px-3 py-1 text-xs rounded-full 
                    {{ $user->role === 'admin' ? 'bg-red-600 text-white' : 
                       ($user->role === 'developer' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white') }}">
                    {{ ucfirst($user->role) }}
                </span>

                <div class="mt-4 flex justify-center gap-2">
                    <a href="{{ route('admin.users.show', $user->id) }}" class="px-2 py-1 text-sm bg-indigo-600 rounded hover:bg-indigo-500">View</a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="px-2 py-1 text-sm bg-blue-600 rounded hover:bg-blue-500">Edit</a>
                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button class="px-2 py-1 text-sm bg-red-600 rounded hover:bg-red-500">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
