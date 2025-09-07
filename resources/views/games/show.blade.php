@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <div class="bg-gray-800 rounded shadow p-6 mb-6 flex flex-col md:flex-row gap-6">
        @if($game->image)
            <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="w-full md:w-1/3 h-64 object-cover rounded">
        @else
            <div class="w-full md:w-1/3 h-64 bg-gray-700 rounded flex items-center justify-center text-gray-400">
                No Image
            </div>
        @endif

        <div class="flex-1">
            <h1 class="text-3xl font-bold text-indigo-400">{{ $game->title }}</h1>
            <p class="text-green-400 text-xl mt-2">$ {{ number_format($game->price, 2) }}</p>
            <p class="text-gray-300 mt-4">Developer: {{ $game->developer->name }}</p>

            <p class="text-gray-300 mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Add your game description here.</p>

            <button class="mt-6 bg-indigo-600 px-4 py-2 rounded hover:bg-indigo-500 text-white">
                Add to Cart
            </button>
        </div>
    </div>

</div>
@endsection
