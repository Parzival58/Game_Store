@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-8 bg-gray-800 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold text-indigo-400 mb-4">✏️ Edit User</h1>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-300">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                   class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600">
        </div>

        <div>
            <label class="block text-gray-300">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                   class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600">
        </div>

        <div>
            <label class="block text-gray-300">Role</label>
            <select name="role" class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600">
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                <option value="developer" {{ $user->role == 'developer' ? 'selected' : '' }}>Developer</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-4 py-2 bg-indigo-600 rounded hover:bg-indigo-500">Update</button>
            <a href="{{ route('admin.user.index') }}" class="px-4 py-2 bg-gray-600 rounded hover:bg-gray-500">Cancel</a>
        </div>
    </form>
</div>
@endsection
