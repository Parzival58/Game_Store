@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <!-- Header Section -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl font-bold text-indigo-400">Welcome, {{ Auth::user()->name }}</h1>
    </div>

    <!-- Release New Game & Monthly Record Buttons -->
    <div class="mb-8 flex justify-between">
        <a href="{{ route('developer.games.create') }}" 
           class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-500 shadow">
            Release New Game
        </a>

        <a href="{{ route('developer.sales.overview') }}" 
           class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-500 shadow">
            See Monthly Record
        </a>
    </div>

    <!-- Your Games Section -->
    <div>
        <h2 class="text-2xl font-semibold text-white mb-4">Your Games</h2>

        @if(isset($games) && $games->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($games as $game)
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow flex flex-col p-4">
                        <!-- Game Image -->
                        @if($game->image)
                            <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="h-40 w-full object-cover rounded mb-3">
                        @else
                            <div class="h-40 w-full bg-gray-700 flex items-center justify-center text-gray-400 mb-3">
                                No Image
                            </div>
                        @endif

                        <!-- Game Info -->
                        <h3 class="text-white font-bold text-lg">{{ $game->title }}</h3>
                        <p class="text-green-400 font-semibold mb-2">
                            @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                                <span class="line-through text-gray-400">${{ number_format($game->price, 2) }}</span>
                                ${{ number_format($game->sale_price, 2) }}
                            @else
                                ${{ number_format($game->price, 2) }}
                            @endif
                        </p>
                        <p class="text-gray-300 text-sm mb-3">{{ Str::limit($game->description, 60) }}</p>

                        <!-- Stats -->
                        <div class="text-sm text-gray-400 mb-3">
                            <p><span class="font-semibold text-white">Sales:</span> {{ $game->totalSales() }}</p>
                            <p><span class="font-semibold text-white">Revenue:</span> ${{ number_format($game->totalRevenue(), 2) }}</p>
                            <p><span class="font-semibold text-white">Wishlists:</span> {{ $game->wishlistCount() }}</p>
                            <p><span class="font-semibold text-white">Avg Rating:</span> {{ number_format($game->averageRating(), 1) }}</p>
                        </div>

                        <!-- Chart -->
                        <canvas id="chart-{{ $game->id }}" class="mb-4"></canvas>

                        <!-- Action Buttons -->
                        <div class="mt-auto flex justify-between items-center gap-2">
                            <a href="{{ route('developer.games.edit', $game->id) }}" class="text-indigo-400 text-sm hover:underline">Edit</a>

                            <form action="{{ route('developer.games.destroy', $game->id) }}" method="POST" onsubmit="return confirm('Delete this game?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 text-sm hover:underline">Delete</button>
                            </form>

                            <button type="button" class="text-yellow-400 text-sm hover:underline"
                                    onclick="document.getElementById('sale-modal-{{ $game->id }}').classList.remove('hidden')">
                                Put on Sale
                            </button>
                        </div>
                    </div>

                    <!-- Sale Modal -->
                    <div id="sale-modal-{{ $game->id }}" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                        <div class="bg-gray-900 p-6 rounded-lg w-96 relative">
                            <h3 class="text-xl font-semibold text-white mb-4">Put "{{ $game->title }}" on Sale</h3>

                            <form action="{{ route('developer.games.sale', $game->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="block text-gray-200 mb-1" for="discount_percent_{{ $game->id }}">Discount (%)</label>
                                    <input type="number" name="discount_percent" id="discount_percent_{{ $game->id }}" min="1" max="99"
                                           class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                                           value="{{ old('discount_percent', $game->discount_percent ?? '') }}" required>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-gray-200 mb-1" for="sale_duration_{{ $game->id }}">Duration (days)</label>
                                    <input type="number" name="sale_duration" id="sale_duration_{{ $game->id }}" min="1"
                                           class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                                           value="{{ old('sale_duration', isset($game->sale_ends_at) ? \Carbon\Carbon::parse($game->sale_ends_at)->diffInDays(now()) : '') }}" required>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button type="button" class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-600"
                                            onclick="document.getElementById('sale-modal-{{ $game->id }}').classList.add('hidden')">
                                        Cancel
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-black rounded hover:bg-yellow-400">
                                        Apply Sale
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Chart Script -->
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            const ctx = document.getElementById("chart-{{ $game->id }}");
                            if (ctx) {
                                new Chart(ctx, {
                                    type: 'line',
                                    data: {
                                        labels: {!! json_encode(collect($game->monthlySales())->pluck('month')) !!},
                                        datasets: [
                                            {
                                                label: 'Sales',
                                                data: {!! json_encode(collect($game->monthlySales())->pluck('sales')) !!},
                                                borderColor: 'rgba(59, 130, 246, 1)',
                                                backgroundColor: 'rgba(59, 130, 246, 0.3)',
                                                fill: true,
                                                tension: 0.3
                                            },
                                            {
                                                label: 'Revenue ($)',
                                                data: {!! json_encode(collect($game->monthlySales())->pluck('revenue')) !!},
                                                borderColor: 'rgba(16, 185, 129, 1)',
                                                backgroundColor: 'rgba(16, 185, 129, 0.3)',
                                                fill: true,
                                                tension: 0.3
                                            }
                                        ]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: {
                                            legend: { labels: { color: '#fff' } }
                                        },
                                        scales: {
                                            x: { ticks: { color: '#ccc' }, grid: { color: '#444' } },
                                            y: { ticks: { color: '#ccc' }, grid: { color: '#444' } }
                                        }
                                    }
                                });
                            }
                        });
                    </script>
                @endforeach
            </div>
        @else
            <p class="text-gray-400">You haven't uploaded any games yet.</p>
        @endif
    </div>
</div>
@endsection
