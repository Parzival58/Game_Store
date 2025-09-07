@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-8 bg-gray-800 text-white rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">Purchase: {{ $game->title }}</h1>
    <p class="mb-4">{{ $game->description }}</p>
    <p class="mb-6 font-semibold text-green-400">Price: ${{ number_format($game->price, 2) }}</p>

    <form action="{{ route('payment.process') }}" method="POST">
        @csrf
        <input type="hidden" name="game_id" value="{{ $game->id }}">
        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 py-2 rounded text-white font-bold">
            Pay Now
        </button>
    </form>
</div>
@endsection
