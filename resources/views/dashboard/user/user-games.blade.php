@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <!-- Games Grid -->
    @if($games->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($games as $game)
                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg flex flex-col relative">
                    
                    <!-- Game Image -->
                    @if($game->image)
                        <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="h-48 w-full object-cover">
                    @else
                        <div class="h-48 w-full bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                    @endif

                    <!-- SALE Badge with Countdown -->
                    @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                        <span class="sale-badge absolute top-2 left-2 bg-red-600 text-white px-2 py-1 text-xs font-bold rounded"
                              data-end="{{ $game->sale_ends_at }}" 
                              data-original-price="{{ $game->price }}">
                            SALE - <span class="sale-countdown">{{ now()->diffInDays($game->sale_ends_at) }}d left</span>
                        </span>
                    @endif

                    <!-- Game Info -->
                    <div class="p-4 flex flex-col flex-1">
                        <h5 class="text-lg font-semibold text-white mb-2">{{ $game->title }}</h5>

                        <!-- Price / Sale Price -->
                        <p class="mb-4 price-display" 
                           data-sale-price="{{ $game->sale_price }}" 
                           data-original-price="{{ $game->price }}">
                            @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                                <span class="line-through text-gray-400">${{ number_format($game->price, 2) }}</span>
                                <span class="text-green-400 font-semibold ml-2">${{ number_format($game->sale_price, 2) }}</span>
                            @else
                                <span class="text-green-400 font-semibold">{{ $game->is_free ? 'Free' : '$'.number_format($game->price, 2) }}</span>
                            @endif
                        </p>

                        <!-- Description -->
                        <p class="text-gray-400 text-sm mb-4">{{ Str::limit($game->description, 80) }}</p>

                        <!-- View Details Button -->
                        <a href="{{ route('user.games.show', $game->id) }}" class="mt-auto bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500 text-center">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $games->links() }}
        </div>
    @else
        <p class="text-gray-400">No games found.</p>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateSales() {
        document.querySelectorAll('.sale-badge').forEach(badge => {
            const endRaw = badge.dataset.end;
            if (!endRaw) return;
            const endDate = new Date(endRaw);
            const now = new Date();
            const diff = endDate - now;

            const container = badge.closest('.flex') || badge.parentElement;

            if (diff <= 0) {
                badge.remove();
                if (container) {
                    const priceEl = container.querySelector('.price-display');
                    if (priceEl) {
                        const original = priceEl.dataset.originalPrice ?? priceEl.getAttribute('data-original-price');
                        if (original) priceEl.innerHTML = '$' + parseFloat(original).toFixed(2);
                    }
                }
            } else {
                const span = badge.querySelector('.sale-countdown');
                const days = Math.floor(diff / (1000*60*60*24));
                const hours = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
                const minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
                if (span) span.textContent = `${days}d ${hours}h ${minutes}m left`;
            }
        });
    }

    updateSales();
    setInterval(updateSales, 60000); // Update every minute
});
</script>
@endsection
