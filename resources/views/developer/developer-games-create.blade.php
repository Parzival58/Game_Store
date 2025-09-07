@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-gray-900 rounded-lg shadow">

    <h1 class="text-3xl font-bold text-white mb-6">Release New Game</h1>

    <form action="{{ route('developer.games.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-gray-200 mb-1">Title</label>
            <input type="text" name="title" id="title"
                   class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                   value="{{ old('title') }}" required>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-gray-200 mb-1">Description</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700">{{ old('description') }}</textarea>
        </div>

        <!-- Price & Free Game -->
        <div class="mb-4 flex items-center gap-4">
            <div class="flex-1">
                <label for="price" class="block text-gray-200 mb-1">Price ($)</label>
                <input type="number" name="price" id="price" step="0.01" min="0"
                       class="w-full p-2 rounded bg-gray-800 text-white border border-gray-700"
                       value="{{ old('price') }}" required>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_free" id="is_free" value="1"
                       class="h-5 w-5" {{ old('is_free') ? 'checked' : '' }}>
                <label for="is_free" class="text-gray-200">Free Game</label>
            </div>
        </div>

        <!-- Game Image -->
        <div class="mb-4">
            <label for="image" class="block text-gray-200 mb-1">Game Image</label>
            <input type="file" name="image" id="image" class="w-full text-gray-200">
        </div>

        <button type="submit"
                class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-500 shadow">
            Add Game
        </button>
    </form>
</div>

<script>
    // Toggle price input if "Free Game" is checked
    const isFreeCheckbox = document.getElementById('is_free');
    const priceInput = document.getElementById('price');

    const togglePrice = () => {
        if (isFreeCheckbox.checked) {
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
