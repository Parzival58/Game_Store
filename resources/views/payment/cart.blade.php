@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200">
    <h1 class="text-3xl font-bold text-indigo-400 mb-6">Your Cart</h1>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="bg-green-600 text-white px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="bg-blue-600 text-white px-4 py-3 rounded mb-6">
            {{ session('info') }}
        </div>
    @endif

    @if($games->isEmpty())
        <p class="text-gray-400">Your cart is empty.</p>
    @else
        <table class="w-full bg-gray-800 rounded-lg overflow-hidden">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Game</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($games as $game)
                @php
                    $isOnSale = $game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at);
                    $displayPrice = $isOnSale ? $game->sale_price : $game->price;
                @endphp
                <tr class="border-b border-gray-700">
                    <td class="px-4 py-2">{{ $game->title }}</td>
                    <td class="px-4 py-2">
                        @if($isOnSale)
                            <span class="line-through text-gray-400">${{ number_format($game->price, 2) }}</span>
                            ${{ number_format($game->sale_price, 2) }}
                        @else
                            ${{ number_format($game->price, 2) }}
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        <form action="{{ route('cart.remove', $game->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-500 px-2 py-1 rounded">
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex flex-col md:flex-row justify-between items-center md:items-end gap-4">
            <p class="text-xl font-bold">
                Total: ${{ number_format($games->sum(function($g){ return ($g->sale_price && $g->sale_ends_at && now()->lt($g->sale_ends_at)) ? $g->sale_price : $g->price; }), 2) }}
            </p>
            <form action="{{ route('cart.checkout') }}" method="POST" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-500 px-6 py-3 rounded-lg text-white font-bold w-full md:w-auto">
                    Checkout
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
