@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-indigo-400">Combined Monthly Sales</h1>
        <a href="{{ route('developer.dashboard') }}" 
           class="bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-600">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Chart Container -->
    <div class="bg-gray-800 rounded-lg shadow p-6">
        <canvas id="combinedSalesChart" class="w-full h-96"></canvas>
    </div>

    <!-- Table of Records -->
    <div class="mt-8">
        <h2 class="text-2xl text-white font-semibold mb-4">Monthly Breakdown</h2>
        <div class="overflow-x-auto rounded-lg">
            <table class="min-w-full bg-gray-800 rounded-lg">
                <thead class="bg-gray-700 text-gray-300">
                    <tr>
                        <th class="px-6 py-3 text-left">Month</th>
                        <th class="px-6 py-3 text-left">Total Sales</th>
                        <th class="px-6 py-3 text-left">Revenue ($)</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    @forelse($monthlySales as $record)
                        <tr class="border-t border-gray-700">
                            <td class="px-6 py-3">{{ $record->month }}</td>
                            <td class="px-6 py-3">{{ $record->sales }}</td>
                            <td class="px-6 py-3">${{ number_format($record->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-3 text-center text-gray-400">No sales data available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById("combinedSalesChart").getContext("2d");

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlySales->pluck('month')) !!},
                datasets: [
                    {
                        label: 'Total Sales',
                        data: {!! json_encode($monthlySales->pluck('sales')) !!},
                        borderColor: 'rgba(59, 130, 246, 1)',
                        backgroundColor: 'rgba(59, 130, 246, 0.3)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Revenue ($)',
                        data: {!! json_encode($monthlySales->pluck('revenue')) !!},
                        borderColor: 'rgba(16, 185, 129, 1)',
                        backgroundColor: 'rgba(16, 185, 129, 0.3)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#fff' }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                scales: {
                    x: {
                        ticks: { color: '#ccc' },
                        grid: { color: '#444' }
                    },
                    y: {
                        ticks: { color: '#ccc' },
                        grid: { color: '#444' }
                    }
                }
            }
        });
    });
</script>
@endsection
