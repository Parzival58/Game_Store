@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-gray-900 rounded-lg shadow">

    <!-- Game Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-indigo-400">{{ $game->title }}</h1>
        <p class="text-gray-300 mt-2 text-lg">
            Price: 
            @if($game->is_free)
                Free
            @elseif($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                <span class="line-through text-gray-500">${{ number_format($game->price, 2) }}</span>
                <span class="text-green-400">${{ number_format($game->sale_price, 2) }}</span>
            @else
                ${{ number_format($game->price, 2) }}
            @endif
        </p>
    </div>

    <!-- Game Image -->
    @if($game->image)
        <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" 
             class="w-full h-64 object-cover rounded mb-6">
    @else
        <div class="w-full h-64 bg-gray-700 flex items-center justify-center text-gray-400 rounded mb-6">
            No Image Available
        </div>
    @endif

    <!-- Game Description -->
    <div class="bg-gray-800 p-4 rounded mb-6">
        <h2 class="text-xl font-semibold text-white mb-2">About This Game</h2>
        <p class="text-gray-300">{{ $game->description ?? 'No description provided.' }}</p>
    </div>

    <!-- Navigation -->
    <a href="{{ route('developer.dashboard') }}" 
       class="inline-block bg-indigo-600 px-6 py-3 rounded-lg hover:bg-indigo-500 text-white shadow">
        ← Back to Dashboard
    </a>
</div>
@endsection
