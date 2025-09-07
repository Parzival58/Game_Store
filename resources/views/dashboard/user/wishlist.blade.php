@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200">

    <!-- Wishlist Heading -->
    <h1 class="text-4xl font-bold text-center text-indigo-400 mb-10">
        {{ Auth::user()->name }}'s Wishlist
    </h1>

    @if($wishlistedGames->isEmpty())
        <p class="text-gray-400 text-center text-lg">You haven't added any games to your wishlist yet.</p>
    @else
        <!-- Games List -->
        <div class="space-y-6">
            @foreach($wishlistedGames as $game)
                <div class="bg-gray-800 rounded-lg shadow hover:shadow-xl transition flex flex-col md:flex-row overflow-hidden">

                    <!-- Thumbnail -->
                    <a href="{{ route('user.games.show', $game->id) }}" class="md:w-1/3">
                        <img src="{{ $game->image ? asset('storage/'.$game->image) : 'https://via.placeholder.com/300x150' }}" 
                             alt="{{ $game->title }}" 
                             class="w-full h-48 md:h-full object-cover">
                    </a>

                    <!-- Game Info -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Title -->
                            <h2 class="text-2xl font-bold text-white">{{ $game->title }}</h2>

                            <!-- Reviews -->
                            <p class="text-sm text-gray-400 mt-1">
                                English Reviews: 
                                <span class="text-green-400 font-semibold">
                                    {{ $game->reviews_summary ?? 'No Reviews Yet' }}
                                </span>
                            </p>

                            <!-- Release Date -->
                            <p class="text-sm text-gray-400 mt-1">
                                Release Date: {{ $game->release_date ? \Carbon\Carbon::parse($game->release_date)->format('M d, Y') : 'TBA' }}
                            </p>

                            <!-- Price -->
                            <p class="text-green-400 text-lg font-bold mt-2">
                                ${{ number_format($game->price, 2) }}
                            </p>

                            <!-- Tags -->
                            @if($game->tags)
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @foreach(explode(',', $game->tags) as $tag)
                                        <span class="bg-gray-700 text-xs px-2 py-1 rounded">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Bottom Section -->
                        <div class="mt-4 flex items-center justify-between">
                            <!-- Added On -->
                            <p class="text-gray-400 text-sm">
                                Added on {{ $game->pivot->created_at->format('M d, Y') }}
                            </p>

                            <!-- Remove from Wishlist Button -->
                            <form action="{{ route('user.wishlist.toggle', $game->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded font-semibold transition">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
