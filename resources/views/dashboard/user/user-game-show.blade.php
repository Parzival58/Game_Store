@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200">

    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-600 text-white p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('user.games.index') }}" 
           class="bg-gray-700 hover:bg-gray-600 px-6 py-3 rounded-lg text-white inline-block">
            ← Back to Store
        </a>
    </div>

    <!-- Hero Section -->
    <div class="relative bg-gray-900 rounded-lg shadow-lg overflow-hidden mb-10">
        @if($game->image)
            <img src="{{ asset('storage/'.$game->image) }}" 
                 alt="{{ $game->title }}" 
                 class="w-full h-96 object-cover opacity-70">
        @else
            <div class="w-full h-96 bg-gray-700 flex items-center justify-center text-gray-400">
                No Image
            </div>
        @endif

        <!-- SALE Badge -->
        @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
            <div class="absolute top-4 left-4 bg-red-600 text-white px-3 py-1 text-sm font-bold rounded flex items-center space-x-2 shadow-lg">
                <span>SALE</span>
                <span class="sale-countdown">{{ now()->diffInDays($game->sale_ends_at) }}d left</span>
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/70 to-transparent"></div>

        <div class="absolute bottom-6 left-6">
            <h1 class="text-4xl font-bold text-white mb-2">{{ $game->title }}</h1>
            <p class="text-gray-300">
                By <span class="font-semibold">{{ $game->developer->name ?? 'Unknown Developer' }}</span> • 
                Released: {{ ($game->release_date ?? $game->created_at)->format('j M, Y') }}
            </p>
        </div>
    </div>

    @php
        // Ratings & Reviews
        $avgRating = $game->reviews->avg('rating');
        $reviewCount = $game->reviews->count();
        $recentReviews = $game->reviews()->with('user')->latest()->take(10)->get();
        $userReview = auth()->check() ? $game->reviews()->where('user_id', auth()->id())->first() : null;

        // Cart & Library
        $cart = session('cart', []);
        $inCart = in_array($game->id, $cart);
        $inLibrary = auth()->check() ? \App\Models\Purchase::where('user_id', auth()->id())->where('game_id', $game->id)->exists() : false;

        // Dynamic Price (sale handling)
        $finalPrice = $game->is_free ? 0 : ($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at) ? $game->sale_price : $game->price);
    @endphp

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Game Info -->
        <div class="lg:col-span-2 space-y-6">

            <!-- About Section -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4 text-indigo-400">About This Game</h2>
                <p class="text-gray-300 leading-relaxed">
                    {{ $game->description ?? 'No description available.' }}
                </p>
            </div>

            <!-- Screenshots -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4 text-indigo-400">Screenshots</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @if(!empty($game->screenshots))
                        @foreach($game->screenshots as $screenshot)
                            <img src="{{ asset('storage/'.$screenshot) }}" alt="Screenshot" class="rounded-lg shadow object-cover h-48 w-full">
                        @endforeach
                    @else
                        <p class="text-gray-400">No screenshots available.</p>
                    @endif
                </div>
            </div>

            <!-- System Requirements -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4 text-indigo-400">System Requirements</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Minimum -->
                    <div>
                        <h3 class="font-semibold text-gray-300 mb-2">Minimum:</h3>
                        @if($game->minimum_requirements)
                            <pre class="text-gray-400 whitespace-pre-wrap">{{ $game->minimum_requirements }}</pre>
                        @else
                            <p class="text-gray-400">Not specified.</p>
                        @endif
                    </div>
                    <!-- Recommended -->
                    <div>
                        <h3 class="font-semibold text-gray-300 mb-2">Recommended:</h3>
                        @if($game->recommended_requirements)
                            <pre class="text-gray-400 whitespace-pre-wrap">{{ $game->recommended_requirements }}</pre>
                        @else
                            <p class="text-gray-400">Not specified.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4 text-indigo-400">User Reviews</h2>

                <!-- Average Rating -->
                <p class="text-gray-300 mb-4">
                    Average Rating: 
                    <span class="text-yellow-400 font-bold">{{ $avgRating ? number_format($avgRating, 1) : 'N/A' }}/5</span> 
                    ({{ $reviewCount }} review{{ $reviewCount !== 1 ? 's' : '' }})
                </p>

                <!-- Leave/Update Review Button -->
                @auth
                    <button id="leaveReviewBtn" class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded text-white font-semibold mb-6">
                        {{ $userReview ? 'Update Your Review' : 'Leave a Review' }}
                    </button>

                    <!-- Review Modal -->
                    <div id="reviewModal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
                        <div class="bg-gray-800 p-6 rounded-lg w-full max-w-lg">
                            <h3 class="text-xl font-bold mb-4 text-indigo-400">Your Review for {{ $game->title }}</h3>
                            <form method="POST" action="{{ route('user.games.review.store', $game->id) }}">
                                @csrf
                                <div class="flex items-center mb-4 space-x-2">
                                    <input type="hidden" name="rating" id="ratingInput" value="{{ $userReview->rating ?? 0 }}">
                                    <div id="starContainer" class="flex space-x-1 cursor-pointer">
                                        @for($i=1;$i<=5;$i++)
                                            <svg data-value="{{ $i }}" xmlns="http://www.w3.org/2000/svg" fill="{{ $userReview && $userReview->rating >= $i ? 'gold' : 'gray' }}" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.01 6.166a1 1 0 00.95.69h6.462c.969 0 1.371 1.24.588 1.81l-5.227 3.794a1 1 0 00-.364 1.118l2.01 6.166c.3.921-.755 1.688-1.54 1.118l-5.227-3.794a1 1 0 00-1.176 0l-5.227 3.794c-.784.57-1.838-.197-1.539-1.118l2.01-6.166a1 1 0 00-.364-1.118L2.04 11.593c-.783-.57-.38-1.81.588-1.81h6.461a1 1 0 00.951-.69l2.01-6.166z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <textarea name="review" class="w-full p-3 rounded bg-gray-700 text-gray-200 mb-4" rows="4" placeholder="Write your review...">{{ $userReview->review ?? '' }}</textarea>
                                <label class="flex items-center space-x-2 mb-4">
                                    <input type="checkbox" name="is_positive" value="1" {{ $userReview && $userReview->is_positive ? 'checked' : '' }}>
                                    <span class="text-gray-300">Recommended</span>
                                </label>
                                <div class="flex justify-end space-x-3">
                                    <button type="button" id="cancelReviewBtn" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded text-white">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded text-white">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <p class="text-gray-400 mb-6">Login to leave a review.</p>
                @endauth

                <!-- Recent Reviews -->
                @forelse($recentReviews as $review)
                    <div class="bg-gray-700 p-4 rounded mb-3">
                        <div class="flex justify-between items-center mb-1">
                            <p class="text-white font-semibold">{{ $review->user->name }}</p>
                            <p class="text-gray-400 text-sm">{{ $review->created_at->format('j M, Y') }}</p>
                        </div>
                        <p class="text-yellow-400 font-semibold">Rating: {{ $review->rating }}/5</p>
                        <p class="text-green-400 font-semibold">{{ $review->is_positive ? 'Recommended' : 'Not Recommended' }}</p>
                        <p class="mt-2 text-gray-300">{{ $review->review }}</p>
                    </div>
                @empty
                    <p class="text-gray-400">No reviews yet. Be the first to review this game!</p>
                @endforelse
            </div>
        </div>

        <!-- Right: Purchase & Details -->
        <div class="space-y-6">

            <!-- Buy / Wishlist -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 text-indigo-400">Buy</h2>
                <p id="gamePrice" class="text-3xl font-semibold text-green-400 mb-6">
                    {{ $game->is_free ? 'Free to Play' : '$'.number_format($finalPrice, 2) }}
                    @if($game->sale_price && $game->sale_ends_at && now()->lt($game->sale_ends_at))
                        <span id="originalPrice" class="text-gray-400 line-through text-lg ml-2">${{ number_format($game->price,2) }}</span>
                    @endif
                </p>

                @auth
                    @if($inLibrary)
                        <div id="libraryMessage" class="text-center bg-gray-700 text-white py-3 rounded-lg font-semibold">
                            In Library
                        </div>
                    @else
                        <div id="purchaseButtons" class="flex flex-col space-y-3">
                            <!-- Add to Cart -->
                            <form id="addToCartForm" action="{{ route('cart.add', $game->id) }}" method="POST">
                                @csrf
                                <button type="submit" id="addToCartBtn" 
                                        class="block w-full text-center py-3 rounded-lg text-lg font-bold
                                        {{ $inCart ? 'bg-red-600 hover:bg-red-500' : 'bg-indigo-600 hover:bg-indigo-500' }}">
                                    {{ $inCart ? 'Remove from Cart' : ($game->is_free ? 'Play Now' : 'Add to Cart') }}
                                </button>
                            </form>
                            <!-- Wishlist -->
                            <button id="wishlistBtn" 
                                    data-game="{{ $game->id }}"
                                    class="w-full text-center @if($inWishlist) bg-red-600 hover:bg-red-500 @else bg-gray-700 hover:bg-gray-600 @endif py-3 rounded-lg text-lg font-semibold">
                                @if($inWishlist) - Remove from Wishlist @else + Add to Wishlist @endif
                            </button>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" 
                       class="block w-full text-center bg-gray-700 hover:bg-gray-600 py-3 rounded-lg text-lg font-bold">
                        Login to Purchase
                    </a>
                @endauth
            </div>

            <!-- Report a Bug -->
            <div class="bg-gray-800 rounded-lg shadow p-6 mt-4">
                <h2 class="text-xl font-bold mb-4 text-red-400">Report a Bug</h2>
                @auth
                    <button id="reportBugBtn" class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded text-white font-semibold w-full">
                        Report a Bug
                    </button>

                    <!-- Bug Report Modal -->
                    <div id="bugModal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
                        <div class="bg-gray-800 p-6 rounded-lg w-full max-w-lg">
                            <h3 class="text-xl font-bold mb-4 text-red-400">Report a Bug for {{ $game->title }}</h3>
                            <form id="bugForm">
                                @csrf
                                <textarea name="description" class="w-full p-3 rounded bg-gray-700 text-gray-200 mb-4" rows="5" placeholder="Describe the bug..."></textarea>
                                <div class="flex justify-end space-x-3">
                                    <button type="button" id="cancelBugBtn" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 rounded text-white">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 rounded text-white">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" 
                    class="block w-full text-center bg-gray-700 hover:bg-gray-600 py-3 rounded text-white font-semibold">
                        Login to Report
                    </a>
                @endauth
            </div>

            <!-- Game Details -->
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4 text-indigo-400">Game Details</h2>
                <ul class="space-y-2 text-gray-300">
                    <li><span class="font-semibold">Developer:</span> {{ $game->developer->name ?? 'Unknown' }}</li>
                    <li><span class="font-semibold">Release Date:</span> {{ ($game->release_date ?? $game->created_at)->format('j M, Y') }}</li>
                    <li><span class="font-semibold">Average Rating:</span> {{ $avgRating ? number_format($avgRating, 1) : 'N/A' }}/5 ({{ $reviewCount }})</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
@auth
<script>

        // Bug Report Modal Toggle
        document.getElementById('reportBugBtn')?.addEventListener('click', () => {
            document.getElementById('bugModal').classList.remove('hidden');
        });
        document.getElementById('cancelBugBtn')?.addEventListener('click', () => {
            document.getElementById('bugModal').classList.add('hidden');
        });

        // Bug Report Form Submission
        document.getElementById('bugForm')?.addEventListener('submit', function(e){
            e.preventDefault();
            const form = this;
            const description = form.querySelector('textarea[name="description"]').value;

            if(description.trim() === ''){
                alert('Please enter a bug description.');
                return;
            }

            fetch("{{ route('user.bugs.store', $game->id) }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ description })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    alert('Bug reported successfully!');
                    form.reset();
                    document.getElementById('bugModal').classList.add('hidden');
                } else {
                    alert('Failed to report bug. Try again.');
                }
            })
            .catch(() => alert('Error submitting bug.'));
        });

    // Review Modal Toggle
    document.getElementById('leaveReviewBtn')?.addEventListener('click', () => {
        document.getElementById('reviewModal').classList.remove('hidden');
    });
    document.getElementById('cancelReviewBtn')?.addEventListener('click', () => {
        document.getElementById('reviewModal').classList.add('hidden');
    });

    // Star Rating Logic
    const stars = document.querySelectorAll('#starContainer svg');
    const ratingInput = document.getElementById('ratingInput');
    stars.forEach(star => {
        star.addEventListener('mouseover', function() {
            const val = this.getAttribute('data-value');
            stars.forEach(s => s.setAttribute('fill', s.getAttribute('data-value') <= val ? 'gold' : 'gray'));
        });
        star.addEventListener('click', function() {
            const val = this.getAttribute('data-value');
            ratingInput.value = val;
        });
        star.addEventListener('mouseout', function() {
            const current = ratingInput.value;
            stars.forEach(s => s.setAttribute('fill', s.getAttribute('data-value') <= current ? 'gold' : 'gray'));
        });
    });

    // Wishlist Toggle
    document.getElementById('wishlistBtn')?.addEventListener('click', function() {
        const btn = this;
        const gameId = btn.dataset.game;
        fetch(`/user/wishlist/toggle/${gameId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'added'){
                btn.textContent = '- Remove from Wishlist';
                btn.classList.remove('bg-gray-700','hover:bg-gray-600');
                btn.classList.add('bg-red-600','hover:bg-red-500');
            } else if(data.status === 'removed'){
                btn.textContent = '+ Add to Wishlist';
                btn.classList.remove('bg-red-600','hover:bg-red-500');
                btn.classList.add('bg-gray-700','hover:bg-gray-600');
            }
        });
    });

    // Add to Cart
    document.getElementById('addToCartForm')?.addEventListener('submit', function(e){
        e.preventDefault();
        const btn = document.getElementById('addToCartBtn');
        const form = this;
        fetch(form.action, {
            method:'POST',
            headers:{
                'X-CSRF-TOKEN':'{{ csrf_token() }}',
                'Accept':'application/json'
            },
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.status === 'added'){
                if(data.free){
                    window.location.href = '/play/{{ $game->id }}';
                } else {
                    btn.textContent = 'Remove from Cart';
                    btn.classList.remove('bg-indigo-600','hover:bg-indigo-500');
                    btn.classList.add('bg-red-600','hover:bg-red-500');
                }
            } else if(data.status === 'removed'){
                btn.textContent = '{{ $game->is_free ? 'Play Now' : 'Add to Cart' }}';
                btn.classList.remove('bg-red-600','hover:bg-red-500');
                btn.classList.add('bg-indigo-600','hover:bg-indigo-500');
            }
        })
        .catch(()=>window.location.reload());
    });
    
    // SALE Countdown
    const saleBadge = document.querySelector('.sale-badge, .sale-countdown');
    const priceEl = document.getElementById('gamePrice');
    const originalPriceEl = document.getElementById('originalPrice');
    if(saleBadge){
        const countdownSpan = document.querySelector('.sale-countdown');
        const endTime = new Date('{{ $game->sale_ends_at }}').getTime();

        const timer = setInterval(() => {
            const now = new Date().getTime();
            const diff = endTime - now;

            if(diff <= 0){
                clearInterval(timer);
                if(countdownSpan) countdownSpan.textContent = 'SALE Ended';
                if(priceEl && originalPriceEl){
                    priceEl.innerHTML = '$' + originalPriceEl.textContent.replace('$','');
                    originalPriceEl.remove();
                }
            } else {
                const days = Math.floor(diff / (1000*60*60*24));
                const hours = Math.floor((diff % (1000*60*60*24)) / (1000*60*60));
                const minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
                countdownSpan.textContent = `${days}d ${hours}h ${minutes}m left`;
            }
        }, 1000);
    }
</script>
@endauth

@endsection
