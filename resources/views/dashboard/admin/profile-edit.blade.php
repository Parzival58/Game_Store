@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200 flex flex-col items-center">

    <!-- Avatar Upload -->
    <div class="mb-6">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-col items-center">
                <img src="{{ $admin->avatar ? asset('storage/' . $admin->avatar) : asset('storage/avatars/default-avatar.png') }}" 
                     alt="Avatar" 
                     class="w-32 h-32 rounded-full border-2 border-gray-500 object-cover mb-4">
                <input type="file" name="avatar" accept="image/*" class="text-gray-200">
            </div>

            <!-- Username and Name -->
            <div class="w-full max-w-lg grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block mb-1 font-semibold">Username</label>
                    <input type="text" name="username" value="{{ old('username', $admin->username) }}" 
                           class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Name</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" 
                           class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Email and Phone -->
            <div class="w-full max-w-lg grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block mb-1 font-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" 
                           class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" 
                           class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Location -->
            <div class="w-full max-w-lg mt-4">
                <label class="block mb-1 font-semibold">Location</label>
                <input type="text" name="location" value="{{ old('location', $admin->location) }}" 
                       class="w-full px-4 py-2 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Submit -->
            <div class="mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 hover:bg-indigo-500 rounded text-white font-semibold shadow">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
