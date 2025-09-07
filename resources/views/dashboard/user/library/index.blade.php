@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">My Library</h1>

    @if($purchases->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($purchases as $purchase)
                <div class="bg-gray-800 rounded shadow overflow-hidden">
                    <img src="{{ $purchase->game->image ? asset('storage/' . $purchase->game->image) : 'https://via.placeholder.com/300x150' }}" 
                         alt="{{ $purchase->game->title }}" 
                         class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold">{{ $purchase->game->title }}</h2>
                        <p class="text-green-400">${{ number_format($purchase->amount, 2) }}</p>
                        <p class="text-gray-400 text-sm">Purchased on: {{ $purchase->created_at->format('M d, Y') }}</p>
                        <a href="{{ route('user.games.show', $purchase->game->id) }}" 
                           class="mt-2 inline-block px-4 py-2 bg-indigo-600 rounded hover:bg-indigo-500 text-white">Play / Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-400">You haven't purchased any games yet.</p>
    @endif
</div>
@endsection
