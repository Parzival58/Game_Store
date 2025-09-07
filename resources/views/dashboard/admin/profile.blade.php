@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 text-gray-200 flex flex-col items-center">

    <!-- Avatar -->
    <div class="mb-6">
        <img src="{{ $admin->avatar ? asset('storage/' . $admin->avatar) : asset('storage/avatars/default-avatar.png') }}" 
             alt="Avatar" 
             class="w-32 h-32 rounded-full border-2 border-gray-500 object-cover mx-auto">
    </div>

    <!-- Username and Edit Button -->
    <div class="w-full flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">{{ $admin->username ?? 'Admin' }}</h1>

        <a href="{{ route('admin.profile.edit') }}" 
           class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded shadow">
            Edit Profile
        </a>
    </div>

    <!-- Info Section: Personal Info + Admin Stats -->
    <div class="w-full mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Personal Info -->
        <div class="bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Personal Info</h2>
            <p><strong>Name:</strong> {{ $admin->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $admin->email ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $admin->phone ?? 'N/A' }}</p>
            <p><strong>Location:</strong> {{ $admin->location ?? 'N/A' }}</p>
        </div>

        <!-- Admin Stats -->
        <div class="bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold mb-4">Admin Stats</h2>
            <p><strong>Total Users:</strong> {{ $totalUsers ?? 0 }}</p>
            <p><strong>Total Developers:</strong> {{ $totalDevelopers ?? 0 }}</p>
            <p><strong>Total Games:</strong> {{ $totalGames ?? 0 }}</p>
            <p><strong>Total Reports:</strong> {{ $totalReports ?? 0 }}</p>
        </div>

    </div>
</div>
@endsection
