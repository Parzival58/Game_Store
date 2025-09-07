@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-8 space-y-12">

    <!-- Header -->
    <header class="mb-10">
        <h1 class="text-3xl font-bold text-indigo-400">Admin Dashboard</h1>
        <p class="text-gray-400 text-sm">Manage users, games, featured games, and bug reports</p>
    </header>

<!-- Dashboard Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-10">
    <!-- Users Card -->
    <div class="bg-gray-800 hover:bg-gray-700 rounded-lg shadow p-6 text-center">
        <h2 class="text-xl font-bold text-white">Users</h2>
        <div class="text-gray-400 mt-2 space-x-4">
            <span>Player: {{ $users->where('role','user')->count() ?? 0 }}</span>
            <span>Developer: {{ $users->where('role','developer')->count() ?? 0 }}</span>
            <span>Admin: {{ $users->where('role','admin')->count() ?? 0 }}</span>
        </div>
    </div>

        <!-- Games Card -->
        <div class="bg-gray-800 hover:bg-gray-700 rounded-lg shadow p-6 text-center">
            <h2 class="text-xl font-bold text-white">Games</h2>
            <p class="text-gray-400">{{ $games->count() ?? 0 }} games</p>
        </div>

        <!-- Featured Games Card -->
        <div class="bg-gray-800 hover:bg-gray-700 rounded-lg shadow p-6 text-center">
            <h2 class="text-xl font-bold text-white">Featured Games</h2>
            <p class="text-gray-400">{{ $games->where('is_featured', true)->count() ?? 0 }} featured</p>
        </div>

        <!-- Bug Reports Card -->
        <div class="bg-gray-800 hover:bg-gray-700 rounded-lg shadow p-6 text-center">
            <h2 class="text-xl font-bold text-white">Bug Reports</h2>
            <p class="text-gray-400">{{ $bugReports->count() ?? 0 }} reports</p>
        </div>
    </div>


    <!-- Users Section -->
    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-200">All Users</h2>
        <div class="overflow-x-auto bg-gray-800 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-700 text-gray-200">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Role</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($users as $user)
                        <tr>
                            <td class="px-4 py-2">{{ $user->id }}</td>
                            <td class="px-4 py-2">{{ $user->name }}</td>
                            <td class="px-4 py-2">{{ $user->email }}</td>
                            <td class="px-4 py-2">{{ ucfirst($user->role) }}</td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-400 hover:underline">View</a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="text-yellow-400 hover:underline">Edit</a>
                                @if($user->role !== 'admin')
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-2 text-gray-400 text-center">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Games Section -->
    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-200">All Games</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($games as $game)
                <div class="bg-gray-800 p-4 rounded-lg shadow">
                    @if($game->image)
                        <a href="{{ route('admin.games.show', $game->id) }}">
                            <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="w-full h-32 object-cover rounded mb-3">
                        </a>
                    @else
                        <div class="w-full h-32 bg-gray-700 flex items-center justify-center text-gray-400 mb-3">No Image</div>
                    @endif

                    <h5 class="text-white font-bold mb-1">
                        <a href="{{ route('admin.games.show', $game->id) }}" class="hover:underline">{{ $game->title }}</a>
                    </h5>
                    <p class="text-green-400 font-semibold mb-1">${{ number_format($game->price, 2) }}</p>
                    <p class="text-gray-400 text-sm mb-2">{{ Str::limit($game->description, 60) }}</p>

                    <!-- Feature / Unfeature Toggle -->
                    <form action="{{ route('admin.games.toggleFeatured', $game->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-sm py-1 rounded {{ $game->is_featured ? 'bg-green-500' : 'bg-gray-600' }} hover:bg-indigo-500 text-white">
                            {{ $game->is_featured ? 'Unfeature' : 'Feature' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-400 col-span-full">No games available.</p>
            @endforelse
        </div>
    </section>

    <!-- Bug Reports Section -->
    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-200">Bug Reports</h2>
        <div class="overflow-x-auto bg-gray-800 rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-700 text-gray-200">
                <thead class="bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">User</th>
                        <th class="px-4 py-2 text-left">Game</th>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($bugReports as $bug)
                        <tr>
                            <td class="px-4 py-2">{{ $bug->id }}</td>
                            <td class="px-4 py-2">{{ $bug->user->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-2">{{ $bug->game->title ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ Str::limit($bug->title, 50) }}</td>
                            <td class="px-4 py-2">
                                @if($bug->status === 'pending')
                                    <span class="text-yellow-400 font-semibold">Pending</span>
                                @elseif($bug->status === 'assigned')
                                    <span class="text-blue-400 font-semibold">Assigned</span>
                                @elseif($bug->status === 'resolved')
                                    <span class="text-green-400 font-semibold">Resolved</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                @if($bug->status != 'resolved')
                                    <form action="{{ route('admin.bugs.resolve', $bug->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-600 px-2 py-1 rounded hover:bg-green-500 text-white">Resolve</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-2 text-gray-400 text-center">No bug reports.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
