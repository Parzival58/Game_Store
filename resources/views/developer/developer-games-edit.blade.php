@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-gray-900 rounded-lg shadow">

    <h1 class="text-3xl font-bold text-indigo-400 mb-6">Edit Game</h1>

    <form action="{{ route('developer.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div>
            <label class="block text-gray-200 mb-1" for="title">Title</label>
            <input type="text" name="title" id="title" 
                   class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                   value="{{ old('title', $game->title) }}" required>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-gray-200 mb-1" for="description">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700">{{ old('description', $game->description) }}</textarea>
        </div>

        <!-- Price & Free Game -->
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <label class="block text-gray-200 mb-1" for="price">Price ($)</label>
                <input type="number" name="price" id="price" step="0.01" min="0"
                       class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                       value="{{ old('price', $game->price) }}" {{ $game->is_free ? 'disabled' : '' }}>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_free" id="is_free" class="h-5 w-5" {{ old('is_free', $game->is_free) ? 'checked' : '' }}>
                <label class="text-gray-200" for="is_free">Free Game</label>
            </div>
        </div>

        <!-- Current Image -->
        <div>
            <label class="block text-gray-200 mb-1">Current Image</label>
            @if($game->image)
                <img src="{{ asset('storage/'.$game->image) }}" class="w-32 h-32 object-cover rounded mb-2">
            @else
                <div class="w-32 h-32 bg-gray-700 flex items-center justify-center text-gray-400 mb-2">No Image</div>
            @endif
            <input type="file" name="image" class="w-full text-gray-200">
        </div>

        <!-- Screenshots -->
        <div>
            <label class="block text-gray-200 mb-1">Screenshots (multiple allowed)</label>
            @if($game->screenshots && count($game->screenshots) > 0)
                <div class="flex space-x-2 mb-2">
                    @foreach($game->screenshots as $screenshot)
                        <img src="{{ asset('storage/'.$screenshot) }}" class="w-24 h-24 object-cover rounded">
                    @endforeach
                </div>
            @endif
            <input type="file" name="screenshots[]" multiple class="w-full text-gray-200">
        </div>

        <!-- System Requirements -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-200 mb-1" for="minimum_requirements">Minimum Requirements</label>
                <textarea name="minimum_requirements" id="minimum_requirements" rows="4" 
                          class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700">{{ old('minimum_requirements', $game->minimum_requirements) }}</textarea>
            </div>
            <div>
                <label class="block text-gray-200 mb-1" for="recommended_requirements">Recommended Requirements</label>
                <textarea name="recommended_requirements" id="recommended_requirements" rows="4" 
                          class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700">{{ old('recommended_requirements', $game->recommended_requirements) }}</textarea>
            </div>
        </div>

        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-500 shadow">
            Update Game
        </button>
    </form>
</div>

<script>
    const isFreeCheckbox = document.getElementById('is_free');
    const priceInput = document.getElementById('price');

    const togglePrice = () => {
        if(isFreeCheckbox.checked){
            priceInput.value = 0;
            priceInput.disabled = true;
            priceInput.removeAttribute('required');
        } else {
            priceInput.disabled = false;
            priceInput.setAttribute('required', 'required');
        }
    }

    isFreeCheckbox.addEventListener('change', togglePrice);
    window.addEventListener('load', togglePrice);
</script>
@endsection
