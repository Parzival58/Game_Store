@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200">

    <h1 class="text-3xl font-bold text-indigo-400 mb-6">{{ $game->title }} Reviews</h1>

    <!-- Review Submission Form -->
    <div class="bg-gray-800 rounded-lg p-6 mb-6">
        <form action="{{ route('user.games.review.store', $game->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-white font-semibold">Your Rating (1-5):</label>
                <input type="number" name="rating" min="1" max="5" value="5" class="w-20 px-2 py-1 rounded bg-gray-700 text-white">
            </div>

            <div class="mb-4">
                <label class="block text-white font-semibold">Your Review:</label>
                <textarea name="review" rows="3" class="w-full px-3 py-2 rounded bg-gray-700 text-white" placeholder="Write your thoughts..."></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-white font-semibold">Recommendation:</label>
                <select name="is_positive" class="w-40 px-3 py-2 rounded bg-gray-700 text-white">
                    <option value="1">Recommended</option>
                    <option value="0">Not Recommended</option>
                </select>
            </div>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 px-6 py-2 rounded font-bold text-white">
                Submit Review
            </button>
        </form>
    </div>

    <!-- Display All Reviews -->
    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-gray-800 p-4 rounded shadow flex flex-col md:flex-row justify-between">
                <div>
                    <p class="text-white font-semibold">{{ $review->user->name }}</p>
                    <p class="text-sm text-gray-400">{{ $review->created_at->format('M d, Y') }}</p>
                    <p class="text-green-400 font-bold mt-1">{{ $review->is_positive ? 'Recommended' : 'Not Recommended' }}</p>
                    <p class="mt-2 text-gray-200">{{ $review->review }}</p>
                    <p class="mt-1 text-yellow-400 font-semibold">Rating: {{ $review->rating }}/5</p>
                </div>
            </div>
        @empty
            <p class="text-gray-400">No reviews yet. Be the first to review!</p>
        @endforelse
    </div>

</div>
@endsection
