@extends('layout.system-layout')

@section('system-layout')

<div class="flex w-full gap-8">
    <!-- Total Projects -->
    <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Projects</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($projectCount,2)}}</p>
    </div>

    <!-- Total Project Budget -->
    <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Project Budget</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($contract,2)}}</p>
    </div>

    <!-- Total Expenses -->
    <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Expenses</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($actual,2)}}</p>
    </div>

    <!-- Total Revenue -->
    <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Revenue</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($revenue,2)}}</p>
    </div>
</div>
<div class="flex mt-10 gap-8">
    <!-- Project status -->
    <div class="w-1/2 h-72 bg-white rounded-lg shadow p-6 flex justify-center">
        <canvas id="projectsChart" class="w-full h-full"></canvas>
    </div>

    <!-- Count by each condition -->
    <div class="w-1/2 h-72 bg-white rounded-lg shadow p-6 flex justify-center">
        <canvas id="conditionChart" class="w-full h-full"></canvas>
    </div>
</div>

<script>
    // Project Status Chart
    const projectCtx = document.getElementById('projectsChart').getContext('2d');
    const projectsChart = new Chart(projectCtx, {
        type: 'doughnut', // You can change to 'bar', 'pie', etc.
        data: {
            labels: ['Complete', 'Ongoing', 'Overdue'],
            datasets: [{
                label: 'Projects',
                data: [{{ $complete }}, {{ $ongoing }}, {{ $overdue }}],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(255, 99, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Equipment Condition Chart
    const conditionCtx = document.getElementById('conditionChart').getContext('2d');
    const conditionChart = new Chart(conditionCtx, {
        type: 'bar', // You can also use 'pie' or 'doughnut'
        data: {
            labels: ['Excellent', 'Good', 'Poor', 'Broken'],
            datasets: [{
                label: 'Equipment Count',
                data: [{{ $excellentCount }}, {{ $goodCount }}, {{ $poorCount }}, {{ $brokenCount }}],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(255, 99, 132, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });
</script>

@endsection
