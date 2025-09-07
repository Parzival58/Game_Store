@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    <h1 class="text-3xl font-bold text-indigo-400 mb-6">Bug Reports</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($bugReports->count())
    <table class="w-full table-auto bg-gray-800 text-white rounded-lg overflow-hidden">
        <thead>
            <tr class="bg-gray-700">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Title</th>
                <th class="px-4 py-2">Game</th>
                <th class="px-4 py-2">User</th>
                <th class="px-4 py-2">Assigned Developer</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bugReports as $bug)
                <tr class="border-b border-gray-700">
                    <td class="px-4 py-2">{{ $bug->id }}</td>
                    <td class="px-4 py-2">{{ $bug->title }}</td>
                    <td class="px-4 py-2">{{ $bug->game->title ?? 'N/A' }}</td>
                    <td class="px-4 py-2">{{ $bug->user->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2">{{ $bug->developer->name ?? 'Unassigned' }}</td>
                    <td class="px-4 py-2 capitalize">{{ $bug->status }}</td>
                    <td class="px-4 py-2 space-x-2">

                        <!-- Assign developer form -->
                        <form action="{{ route('admin.bugs.assign', $bug->id) }}" method="POST" class="inline">
                            @csrf
                            <select name="developer_id" class="text-black p-1 rounded">
                                <option value="">--Select--</option>
                                @foreach($developers as $dev)
                                    <option value="{{ $dev->id }}" {{ $bug->developer_id == $dev->id ? 'selected' : '' }}>
                                        {{ $dev->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-blue-600 px-2 py-1 rounded hover:bg-blue-500">Assign</button>
                        </form>

                        <!-- Mark resolved -->
                        @if($bug->status != 'resolved')
                        <form action="{{ route('admin.bugs.resolve', $bug->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 px-2 py-1 rounded hover:bg-green-500">Resolve</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p class="text-gray-400 mt-4">No bug reports yet.</p>
    @endif

</div>
@endsection
