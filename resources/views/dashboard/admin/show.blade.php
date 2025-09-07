@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-8 bg-gray-800 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold text-indigo-400 mb-4">👤 User Details</h1>
    
    <p class="text-white"><strong>Name:</strong> {{ $user->name }}</p>
    <p class="text-gray-300"><strong>Email:</strong> {{ $user->email }}</p>
    <p class="text-gray-300"><strong>Role:</strong> {{ ucfirst($user->role) }}</p>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('admin.user.edit', $user->id) }}" class="px-3 py-1 bg-blue-600 rounded hover:bg-blue-500">Edit</a>
        <a href="{{ route('admin.user.index') }}" class="px-3 py-1 bg-gray-600 rounded hover:bg-gray-500">Back</a>
    </div>
</div>
@endsection
