@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200">

    <div class="bg-gray-800 rounded-lg shadow p-6 space-y-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-semibold text-indigo-400">Edit Profile</h2>
            <a href="{{ route('user.profile') }}" 
               class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded shadow">
                Back to Profile
            </a>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('username') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('phone') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold">Address</label>
                        <input type="text" name="address" value="{{ old('address', $user->address) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Password</label>
                        <input type="password" name="password" placeholder="Leave blank to keep current" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Blood Group</label>
                        <input type="text" name="blood_group" value="{{ old('blood_group', $user->blood_group) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold">Location</label>
                        <input type="text" name="location" value="{{ old('location', $user->location) }}" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Avatar</label>
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" 
                                 alt="Current Avatar" class="w-24 h-24 rounded-full mb-2 object-cover">
                        @endif
                        <input type="file" name="avatar" accept="image/*" 
                               class="w-full px-4 py-2 rounded bg-gray-700 text-white">
                        @error('avatar') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded font-bold">
                        Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
