@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-gray-900 rounded-lg shadow">

    <h1 class="text-3xl font-bold text-indigo-400 mb-6">Release New Game</h1>

    <form action="{{ route('developer.games.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Title -->
        <div>
            <label class="block text-gray-200 mb-1" for="title">Title</label>
            <input type="text" name="title" id="title" 
                   class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                   value="{{ old('title') }}" required>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-gray-200 mb-1" for="description">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700">{{ old('description') }}</textarea>
        </div>

        <!-- Price & Free Option -->
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <label class="block text-gray-200 mb-1" for="price">Price ($)</label>
                <input type="number" name="price" id="price" step="0.01" min="0"
                       class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                       value="{{ old('price') }}" required>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_free" id="is_free" value="1" 
                       class="h-5 w-5" {{ old('is_free') ? 'checked' : '' }}>
                <label class="text-gray-200" for="is_free">Free Game</label>
            </div>
        </div>

        <!-- Game Image -->
        <div>
            <label class="block text-gray-200 mb-1" for="image">Game Image</label>
            <input type="file" name="image" id="image" class="w-full text-gray-200">
        </div>

        <!-- Submit Button -->
        <button type="submit" 
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-500 shadow">
            Release Game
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
