@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- Featured Games Carousel --}}
    @if($featuredGames->count() > 0)
    <div class="relative bg-gray-900 text-white mb-10 shadow-lg rounded-lg overflow-hidden">
        <div id="carousel" class="relative overflow-hidden h-80 md:h-[500px]">
            @foreach($featuredGames as $index => $game)
                <div class="carousel-item absolute inset-0 transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                    <div class="flex flex-col md:flex-row h-full">
                        <div class="md:w-1/2 h-80 md:h-full relative">
                            @if($game->image)
                                <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                            @endif

                            {{-- SALE Badge --}}
                            @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                                <span class="sale-badge absolute top-2 left-2 bg-red-600 text-white px-2 py-1 text-xs font-bold rounded"
                                      data-end="{{ $game->sale_ends_at }}" 
                                      data-original-price="{{ $game->price }}">
                                    SALE - <span class="sale-countdown">{{ now()->diffInDays($game->sale_ends_at) }}d left</span>
                                </span>
                            @endif
                        </div>
                        <div class="md:w-1/2 p-8 flex flex-col justify-center">
                            <h1 class="text-4xl font-bold mb-4">{{ $game->title }}</h1>
                            <p class="text-gray-400 mb-6">{{ Str::limit($game->description, 150, '...') }}</p>

                            {{-- Price Display --}}
                            <h3 class="text-green-500 text-2xl font-semibold mb-6 price-display" 
                                data-sale-price="{{ $game->sale_price }}" 
                                data-original-price="{{ $game->price }}">
                                @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                                    <span class="line-through text-gray-400">${{ number_format($game->price, 2) }}</span>
                                    ${{ number_format($game->sale_price, 2) }}
                                @else
                                    {{ $game->is_free ? 'Free' : '$'.number_format($game->price, 2) }}
                                @endif
                            </h3>

                            <div class="flex space-x-4">
                                <a href="{{ route('games.show.public', $game->id) }}" class="bg-indigo-600 px-6 py-3 rounded-lg text-lg hover:bg-indigo-500">
                                    {{ $game->is_free ? 'Play for Free' : 'Play Now' }}
                                </a>
                                <a href="{{ route('games.show.public', $game->id) }}" class="border border-gray-400 px-6 py-3 rounded-lg text-lg hover:bg-gray-700">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Carousel Controls --}}
            <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-gray-700 bg-opacity-50 hover:bg-opacity-80 text-white w-10 h-10 rounded-full flex items-center justify-center">◀</button>
            <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-gray-700 bg-opacity-50 hover:bg-opacity-80 text-white w-10 h-10 rounded-full flex items-center justify-center">▶</button>

            {{-- Counter --}}
            <div id="carouselCounter" class="absolute bottom-4 right-4 bg-gray-800 bg-opacity-70 text-white px-3 py-1 rounded font-semibold text-sm">
                1 / {{ $featuredGames->count() }}
            </div>
        </div>
    </div>
    @endif

    {{-- Recommended Games --}}
    <h3 class="text-xl font-bold text-white mb-6">Recommended for You</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($normalGames as $game)
            <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg flex flex-col relative">
                @if($game->image)
                    <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" class="h-48 w-full object-cover">
                @else
                    <div class="h-48 w-full bg-gray-700 flex items-center justify-center text-gray-400">No Image</div>
                @endif

                {{-- SALE Badge --}}
                @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                    <span class="sale-badge absolute top-2 left-2 bg-red-600 text-white px-2 py-1 text-xs font-bold rounded"
                          data-end="{{ $game->sale_ends_at }}"
                          data-original-price="{{ $game->price }}">
                        SALE - <span class="sale-countdown">{{ now()->diffInDays($game->sale_ends_at) }}d left</span>
                    </span>
                @endif

                <div class="p-4 flex flex-col flex-1">
                    <h5 class="text-lg font-semibold text-white">{{ $game->title }}</h5>

                    {{-- Price Display --}}
                    <p class="text-green-400 mb-4 price-display" 
                       data-sale-price="{{ $game->sale_price }}" 
                       data-original-price="{{ $game->price }}">
                        @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                            <span class="line-through text-gray-400">${{ number_format($game->price, 2) }}</span>
                            ${{ number_format($game->sale_price, 2) }}
                        @else
                            {{ $game->is_free ? 'Free' : '$'.number_format($game->price, 2) }}
                        @endif
                    </p>

                    <a href="{{ route('games.show.public', $game->id) }}" class="mt-auto bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500 text-center">
                        {{ $game->is_free ? 'Play for Free' : 'View' }}
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-400 col-span-full">No games available at the moment.</p>
        @endforelse
    </div>

</div>

<script>
    // Carousel Logic
    const items = document.querySelectorAll('.carousel-item');
    const counter = document.getElementById('carouselCounter');
    let current = 0;
    const showItem = (index) => {
        items.forEach((item, i) => {
            item.classList.toggle('opacity-100', i === index);
            item.classList.toggle('opacity-0', i !== index);
        });
        counter.textContent = `${index + 1} / ${items.length}`;
    }
    document.getElementById('prevBtn').addEventListener('click', () => {
        current = (current - 1 + items.length) % items.length;
        showItem(current);
    });
    document.getElementById('nextBtn').addEventListener('click', () => {
        current = (current + 1) % items.length;
        showItem(current);
    });
    setInterval(() => {
        current = (current + 1) % items.length;
        showItem(current);
    }, 5000);

    // SALE Countdown
    function updateSales() {
        document.querySelectorAll('.sale-badge').forEach(badge => {
            const endDate = new Date(badge.dataset.end);
            const now = new Date();
            const diff = endDate - now;

            if(diff <= 0){
                badge.remove();
                const container = badge.closest('div.flex.flex-col');
                if(container){
                    const priceEl = container.querySelector('.price-display');
                    if(priceEl){
                        const original = priceEl.dataset.originalPrice;
                        priceEl.innerHTML = '$' + parseFloat(original).toFixed(2);
                    }
                }
            } else {
                const span = badge.querySelector('.sale-countdown');
                const days = Math.floor(diff / (1000*60*60*24));
                const hours = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
                const minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
                span.textContent = `${days}d ${hours}h ${minutes}m left`;
            }
        });
    }
    updateSales();
    setInterval(updateSales, 60000);
</script>

@endsection
