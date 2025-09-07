@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h2 class="text-2xl font-bold text-white mb-6">Search Results for "{{ $query }}"</h2>

    @if($games->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($games as $game)
                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg flex flex-col">
                    @if($game->image)
                        <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="h-48 w-full object-cover">
                    @else
                        <div class="h-48 w-full bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                    <div class="p-4 flex flex-col flex-1">
                        <h5 class="text-lg font-semibold text-white">{{ $game->title }}</h5>
                        <p class="text-green-400 mb-4">${{ number_format($game->price, 2) }}</p>
                        <a href="{{ route('user.games.show', $game->id) }}" class="mt-auto bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500 text-center">View</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-400">No games found matching "{{ $query }}".</p>
    @endif
</div>
@endsection
