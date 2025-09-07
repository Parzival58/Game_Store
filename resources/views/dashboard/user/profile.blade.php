@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200 flex flex-col items-center">

    <!-- Avatar -->
    <div class="mb-6">
        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('storage/avatars/default-avatar.png') }}" 
             alt="Avatar" 
             class="w-32 h-32 rounded-full border-2 border-gray-500 object-cover mx-auto">
    </div>

    <!-- Username and Edit Button -->
    <div class="w-full flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">{{ $user->username ?? 'Username' }}</h1>

        <a href="{{ route('user.profile.edit') }}" 
           class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded shadow">
            Edit Profile
        </a>
    </div>

    <!-- Info Section: Personal Info + Other Info -->
    <div class="w-full mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Personal Info -->
        <div class="bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Personal Info</h2>
            <p><strong>Name:</strong> {{ $user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
            <p><strong>Location:</strong> {{ $user->location ?? 'N/A' }}</p>
        </div>

        <!-- Other Info -->
        <div class="bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Other Info</h2>
            <p><strong>Games Owned:</strong> {{ $gamesOwned ?? 0 }}</p>
            <p><strong>Games Wishlisted:</strong> {{ $gamesWishlisted ?? 0 }}</p>
            <p><strong>Games Reviewed:</strong> {{ $gamesReviewed ?? 0 }}</p>
            <p><strong>Total Spending:</strong> ${{ number_format($totalSpending ?? 0, 2) }}</p>
        </div>

    </div>

    <!-- Recent Purchases Section -->
    <div class="bg-gray-800 rounded-lg shadow p-6 w-full mb-6">
        <h2 class="text-2xl font-semibold mb-4">Recent Purchases</h2>

        @if(isset($recentPurchases) && $recentPurchases->count())
            <div class="flex flex-col gap-6">
                @foreach($recentPurchases as $purchase)
                    <div class="flex bg-gray-700 rounded-lg overflow-hidden shadow w-full h-32">
                        <!-- Game Thumbnail -->
                        <a href="{{ route('user.games.show', $purchase->game->id) }}" class="flex-shrink-0 w-40 h-full overflow-hidden relative">
                            <img src="{{ $purchase->game->image ? asset('storage/' . $purchase->game->image) : asset('storage/games/default-thumbnail.png') }}" 
                                 alt="{{ $purchase->game->title ?? 'Game' }}" 
                                 class="absolute top-0 left-0 w-full h-full object-cover">
                        </a>

                        <!-- Purchase Content -->
                        <div class="flex flex-col justify-center p-4 flex-1">
                            <a href="{{ route('user.games.show', $purchase->game->id) }}" class="text-lg font-semibold hover:text-indigo-400">
                                {{ $purchase->game->title ?? 'Game' }}
                            </a>
                            <p class="text-sm text-gray-400 mt-1">
                                Purchased on {{ $purchase->created_at->format('M d, Y') }}
                            </p>
                            <p class="text-green-400 font-semibold mt-1">
                                ${{ number_format($purchase->game->price, 2) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400">You have no recent purchases yet.</p>
        @endif
    </div>

    <!-- Recent Reviews Section -->
    <div class="bg-gray-800 rounded-lg shadow p-6 w-full mb-6">
        <h2 class="text-2xl font-semibold mb-4">Recent Reviews</h2>

        @if(isset($recentReviews) && $recentReviews->count())
            <div class="flex flex-col gap-6">
                @foreach($recentReviews as $review)
                    <div class="flex bg-gray-700 rounded-lg overflow-hidden shadow w-full h-40">
                        <!-- Game Thumbnail -->
                        <a href="{{ route('user.games.show', $review->game->id) }}" class="flex-shrink-0 w-48 h-full overflow-hidden relative">
                            <img src="{{ $review->game->image ? asset('storage/' . $review->game->image) : asset('storage/games/default-thumbnail.png') }}" 
                                 alt="{{ $review->game->title ?? 'Game' }}" 
                                 class="absolute top-0 left-0 w-full h-full object-cover">
                        </a>

                        <!-- Review Content -->
                        <div class="flex flex-col p-4 flex-1">
                            <!-- Game Title -->
                            <a href="{{ route('user.games.show', $review->game->id) }}" class="text-lg font-semibold hover:text-yellow-400">
                                {{ $review->game->title ?? 'Game' }}
                            </a>

                            <!-- Review Text -->
                            <p class="text-gray-200 mt-2 flex-1">{{ Str::limit($review->review, 300) }}</p>

                            <!-- Rating and Recommended -->
                            <div class="flex items-center justify-between mt-auto pt-2 border-t border-gray-600">
                                <!-- Rating Stars -->
                                <div class="flex space-x-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating) 
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.954a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.954c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.954a1 1 0 00-.364-1.118L2.034 9.38c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.954z"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.954a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.954c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.539-1.118l1.287-3.954a1 1 0 00-.364-1.118L2.034 9.38c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.954z"/>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>

                                <!-- Recommended or Not -->
                                <span class="text-sm font-semibold {{ $review->is_positive ? 'text-green-400' : 'text-red-400' }}">
                                    {{ $review->is_positive ? 'Recommended' : 'Not Recommended' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400">You have not posted any reviews yet.</p>
        @endif
    </div>

</div>
@endsection
