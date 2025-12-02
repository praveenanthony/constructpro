@extends('layout.system-layout')

@section('system-layout')

<div>
    <div class="flex w-full gap-8">
        <!-- Total Projects -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Projects</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($projectCount,2)}}</p>
        </div>

        <!-- Total Project Budget -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Project Budget</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($contractCount,2)}}</p>
        </div>

        <!-- Total Expenses -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Expenses</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($actualCount,2)}}</p>
        </div>

        <!-- Total Revenue -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Revenue</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($revenue,2)}}</p>
        </div>
    </div>

    <div class="flex mt-10 gap-8">
        <!-- User Role Distribution -->
        <div class="w-1/2 h-72 bg-blue-50 rounded-lg shadow p-6 flex justify-center">
            <canvas id="userChart" class="w-full h-full"></canvas>
        </div>

        <!-- Equipment Condition Summary -->
        <div class="w-1/2 h-72 bg-orange-50 rounded-lg shadow p-6 flex justify-center">
            <canvas id="equipmentChart" class="w-full h-full"></canvas>
        </div>
    </div>

        <div class="flex mt-10 gap-8">
        <div class="w-1/2 bg-yellow-50 rounded-lg shadow p-6">
            <div class="flex justify-between">
                <div>
                    <h3 class="font-semibold text-gray-700">Project Overview</h3>
                </div>
                <div>
                    <p>Total <span>{{$total}}</span></p>
                </div>
            </div>
            <div class="mt-5 space-y-4">

                <!-- In Progress -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">In Progress</span>
                        <span>{{ $inProgress }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full"
                            style="width: {{ $total > 0 ? ($inProgress / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <!-- Completed -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">Completed</span>
                        <span>{{ $completed }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full"
                            style="width: {{ $total > 0 ? ($completed / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <!-- Overdue -->
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">Overdue</span>
                        <span>{{ $overdue }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full"
                            style="width: {{ $total > 0 ? ($overdue / $total) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="w-1/2 bg-green-50 p-5 rounded-lg shadow h-96">
            <h3 class="font-semibold text-gray-700">Total income </h3>
            <canvas id="projectLineChart"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const chartLabels   = @json($labels);
            const contractData  = @json($contract);
            const estimatedData = @json($estimated);
            const actualData    = @json($actual);

            new Chart(document.getElementById('projectLineChart'), {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Contract Value',
                            data: contractData,
                            borderColor: 'blue',
                            backgroundColor: 'blue',
                            tension: 0.4
                        },
                        {
                            label: 'Estimated Value',
                            data: estimatedData,
                            borderColor: 'orange',
                            backgroundColor: 'orange',
                            tension: 0.4
                        },
                        {
                            label: 'Actual Value',
                            data: actualData,
                            borderColor: 'green',
                            backgroundColor: 'green',
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        </script>
    </div>

</div>
<script>
    // ===== User Role Bar Chart =====
    const userCtx = document.getElementById('userChart').getContext('2d');

    new Chart(userCtx, {
        type: 'bar',
        data: {
            labels: ['Admin', 'Supervisor', 'Quality Supervisor', 'Client'],
            datasets: [{
                label: 'User Count',
                data: [
                    {{ $adminCount }},
                    {{ $supervisorCount }},
                    {{ $qualitySupervisorCount }},
                    {{ $clientCount }}
                ],
                backgroundColor: ['#2563eb', '#22c55e', '#f97316', '#a855f7'],
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'User Role Distribution',
                    font: { size: 16, weight: 'bold' },
                    color: '#1f2937'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' },
                    ticks: { stepSize: 1, color: '#6b7280' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#6b7280' }
                }
            }
        }
    });

    // ===== Equipment Condition Polar Area Chart =====
    const equipmentCtx = document.getElementById('equipmentChart').getContext('2d');

    new Chart(equipmentCtx, {
        type: 'polarArea',
        data: {
            labels: ['Excellent', 'Good', 'Poor', 'Broken'],
            datasets: [{
                label: 'Equipment Condition',
                data: [
                    {{ $excellentCount }},
                    {{ $goodCount }},
                    {{ $poorCount }},
                    {{ $brokenCount }}
                ],
                backgroundColor: ['#22c55e', '#3b82f6', '#f59e0b', '#ef4444'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: {
                    display: true,
                    text: 'Overall Equipment Condition',
                    font: { size: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw;
                            const total = {{ $excellentCount + $goodCount + $poorCount + $brokenCount }};
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            scales: {
                r: {
                    grid: { color: '#e5e7eb' },
                    angleLines: { color: '#d1d5db' },
                    ticks: { display: false }
                }
            }
        }
    });
</script>

@endsection
