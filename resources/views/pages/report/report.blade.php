@extends('layout.system-layout')

@section('system-layout')

<div class="">
    <div class="flex gap-8">
        <!-- Bar Chart -->
        <div class="w-full md:w-2/3 bg-white p-5">
            <canvas id="projectChart" height="180"></canvas>
        </div>

        <!-- Donut Chart -->
        <div class="w-full md:w-1/3 bg-white p-5 flex flex-col justify-center items-center">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 text-center">Cost Distribution</h3>
            <canvas id="donutChart" height="180"></canvas>
        </div>
    </div>
</div>

<div>
    <div class="w-1/3">
        <p class="text-lg font-semibold">Reports</p>
        <p class="text-gray-500 text-sm">Budget analysis and expense tracking</p>
    </div>
    <div class="mt-5 flex gap-5">
        <a href="{{ route('reports.project.view') }}" class="w-1/3 p-5 bg-red-50 rounded-md">
            <img src="{{ asset('icons/Project1.png') }}" alt="" class="mb-2">
            <p class="font-semibold mb-1">Project Reports</p>
            <p>Monitor project progress, timelines, and status for all ongoing and completed work.</p>
        </a>
        <a href="{{ route('reports.expenses.view') }}" class="w-1/3 p-5 bg-red-50 rounded-md">
            <img src="{{ asset('icons/Cost.png') }}" alt="" class="mb-2">
            <p class="font-semibold mb-1">Expenses Reports</p>
            <p>Track and manage all project-related expenses, including materials, labor, and overhead costs.</p>
        </a>
        <div class="w-1/3"></div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ===== BAR CHART =====
    const projectNames = @json($project->pluck('project_name'));
    const contractValues = @json($project->pluck('contract_value'));
    const estimatedValues = @json($project->pluck('estimated_value'));
    const actualValues = @json($project->pluck('actual_value'));

    const ctx = document.getElementById('projectChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: projectNames,
            datasets: [
                {
                    label: 'Contract Value',
                    data: contractValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.7)', // Blue
                },
                {
                    label: 'Estimated Value',
                    data: estimatedValues,
                    backgroundColor: 'rgba(234, 179, 8, 0.7)', // Yellow
                },
                {
                    label: 'Actual Value',
                    data: actualValues,
                    backgroundColor: 'rgba(34, 197, 94, 0.7)', // Green
                },
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    ticks: { color: '#374151' },
                    title: {
                        display: true,
                        text: 'Projects',
                        color: '#374151'
                    }
                },
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Value (LKR)',
                        color: '#374151'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: '#111827' }
                },
                title: {
                    display: true,
                    text: 'Comparison of Project Values',
                    color: '#111827',
                    font: { size: 18 }
                }
            }
        }
    });

    // ===== DONUT CHART =====
    const donutCtx = document.getElementById('donutChart').getContext('2d');
    const equipmentTotal = {{ $equipmentTotal }};
    const laborsTotal = {{ $laborsTotal }};
    const otherTotal = {{ $otherTotal }};

    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Equipment', 'Labors', 'Other'],
            datasets: [{
                data: [equipmentTotal, laborsTotal, otherTotal],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',   // Blue
                    'rgba(234, 179, 8, 0.8)',    // Yellow
                    'rgba(34, 197, 94, 0.8)'     // Green
                ],
                borderColor: '#fff',
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#374151' }
                },
                title: {
                    display: true,
                    text: 'Total Cost Breakdown',
                    color: '#111827',
                    font: { size: 16 }
                }
            }
        }
    });
</script>

@endsection
