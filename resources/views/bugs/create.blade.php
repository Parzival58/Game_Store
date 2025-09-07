@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-3xl font-bold text-indigo-400 mb-6">Submit a Bug Report</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.bugs.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="title" class="block mb-1">Title</label>
            <input type="text" name="title" id="title" class="w-full p-2 rounded text-black" required>
        </div>

        <div class="mb-4">
            <label for="game_id" class="block mb-1">Game (optional)</label>
            <select name="game_id" id="game_id" class="w-full p-2 rounded text-black">
                <option value="">--Select a game--</option>
                @foreach($games as $game)
                    <option value="{{ $game->id }}">{{ $game->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="description" class="block mb-1">Description</label>
            <textarea name="description" id="description" class="w-full p-2 rounded text-black" rows="5" required></textarea>
        </div>

        <button type="submit" class="bg-indigo-600 px-4 py-2 rounded hover:bg-indigo-500">Submit Bug</button>
    </form>

</div>
@endsection
