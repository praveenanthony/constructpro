@extends('layout.system-layout')

@section('system-layout')

    <div class="flex gap-8 justify-between">
        <div class="mr-10 flex gap-8">
            <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
                <a href="{{ route('projects') }}" class="font-semibold text-sm w-fit h-fit">Back</a>
            </div>

            <div class="flex flex-col">
                <label for="" class="text-lg text-orange-500 font-semibold">Project - {{$project->project_name}}</label>
                <label class="text-sm text-black">
                    Building a {{ $project->project_size }} {{ $project->project_type }} for the client.
                </label>
            </div>

        </div>

        <div class="flex gap-8">
            <!-- Invoice Link -->
            <a href="{{ route('invoices', ['id' => $project->id]) }}"
                class="flex items-center bg-black rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
                <img class="w-4 h-4" src="{{ asset('icons/invoice.png') }}" alt="">
                <span>Invoice</span>
            </a>

            <!-- Add Project Link -->
            <a href="{{ route('project.add') }}"
                class="flex items-center bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
                <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
                <span>Add New Project</span>
            </a>
        </div>
    </div>

    <div class="flex gap-5 mt-5">
        <div class="w-1/2 bg-red-50 p-4 rounded-lg">
            <p class="font-semibold mb-4 text-lg">Project Details</p>
            <div class="grid grid-cols-3 gap-4">
                <div class="flex flex-col">
                    <span class="font-semibold">Project ID:</span>
                    <span>{{ $project->project_id }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Client Name:</span>
                    <span>{{ $project->client->f_name }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Project Type:</span>
                    <span>{{ $project->project_type }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Project Size:</span>
                    <span>{{ $project->project_size }}</span>
                </div>
                <div class="flex flex-col col-span-2">
                    <span class="font-semibold">Project Location:</span>
                    <span>{{ $project->project_location }}</span>
                </div>
            </div>
        </div>

        <div class="flex w-1/2 gap-5">
            <!-- Budget Plan -->
            <div class="w-1/2 bg-red-50 p-4 rounded-lg">
                <p class="font-semibold mb-4 text-lg">Budget Plan</p>
                <div class="flex flex-col gap-3">
                    <div class="flex justify-between">
                        <span class="font-medium">Contract Value:</span>
                        <span>{{ number_format($project->contract_value, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Estimated Value:</span>
                        <span>{{ number_format($project->estimated_value ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Actual Budget:</span>
                        <span>{{ number_format($project->actual_value ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium">Revenue:</span>
                        <span>
                            {{ number_format(
                                ($project->actual_value === null || $project->actual_value == 0)
                                ? 0
                                : ($project->contract_value - $project->actual_value),
                                2
                            ) }}
                        </span>

                    </div>
                </div>
            </div>

            <!-- Project Dates & Work -->
            <div class="w-1/2 bg-red-50 p-4 rounded-lg">
                <p class="font-semibold mb-2 text-lg">Project Timeline</p>
                <div class="flex justify-between border-b ">
                    <div class="flex flex-col gap-2">
                        <div class="flex flex-col">
                            <span class="font-medium">Start Date:</span>
                            <span>{{ \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-medium">Finish Date:</span>
                            <span>{{ \Carbon\Carbon::parse($project->finish_date)->format('d-m-Y') }}</span>
                        </div>
                    </div>
                    <div class="flex flex-col items-end justify-center">
                        <span class="font-medium">Remaining Days</span>
                        @php
                            $remainingDays = \Carbon\Carbon::now()->diffInDays(
                                \Carbon\Carbon::parse($project->finish_date),
                                false
                            );
                        @endphp
                        <p>
                            <span class="text-6xl text-orange-500">{{ $remainingDays > 0 ? $remainingDays : 0 }}</span>
                            <span>Day(s)</span>
                        </p>
                    </div>
                </div>

                <div class="mt-2">
                    <span class="font-medium">Total Worked Hours:</span>
                    @php
                        // Example calculation: remaining days * 8 hours per day
                        $workedHours = ($remainingDays > 0 ? $remainingDays : 0) * 8;
                    @endphp
                    <span class="text-orange-500">{{ $workedHours }}</span> hrs
                </div>
            </div>
        </div>

    </div>

    <!-- Second Row: Documents, Project Expenses, Project Completion, Team Members -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mt-5">
        <!-- Documents Card -->
        <div class="bg-red-50 rounded-lg shadow-sm p-6 h-fit">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Documents</h2>
                <span class="text-sm text-gray-500">{{ $project->documents->count() }} files</span>
            </div>

            @php
                $maxDisplay = 3;
                $totalDocs = $project->documents->count();
            @endphp

            <div class="space-y-2">
                @forelse($project->documents->take($maxDisplay) as $document)
                    <div
                        class="flex items-center justify-between p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="flex items-center flex-1 min-w-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 mr-2 flex-shrink-0"
                                viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-700 text-sm truncate">{{ $document->document_name }}</span>
                        </div>
                        <div class="flex gap-1 flex-shrink-0">
                            <button type="button" onclick="viewimage('{{ asset('storage/' . $document->document_path) }}')"
                                class="p-1 text-gray-500 hover:text-blue-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                    <path fill-rule="evenodd"
                                        d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <button type="button" onclick="viewdownload('{{ asset('storage/' . $document->document_path) }}')"
                                class="p-1 text-gray-500 hover:text-green-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-gray-300 mb-2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-sm">No documents</p>
                    </div>
                @endforelse
            </div>

            @if ($totalDocs > $maxDisplay)
                <div class="mt-3 text-center">
                    <form method="GET" action="{{ route('documents') }}">
                        @csrf
                        <input type="hidden" name="project_name" value="{{ $project->project_name }}">
                        <button type="submit" class="text-orange-600 hover:text-orange-700 font-medium text-sm">
                            View All
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Project Expenses Overview Card -->
        <div class="bg-red-50 rounded-lg shadow-sm p-6 h-fit">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Expenses</h2>
            <div class="flex flex-col gap-5">
                <div class="flex justify-center mb-4">
                    <canvas id="budgetChart" width="150" height="150"></canvas>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-start gap-2">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                        </div>
                        <span class="font-semibold">Equipments</span>
                    </div>

                    <div class="flex items-center justify-start gap-2">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                        </div>
                        <span class="font-semibold">Labors</span>
                    </div>

                    <div class="flex items-center justify-start gap-2">
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                        </div>
                        <span class="font-semibold">Others</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Completion Card -->
        <div class="bg-red-50 rounded-lg shadow-sm p-6 h-fit">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Completion</h2>

            <div class="flex justify-center items-center mb-4">
                <div class="relative">
                    <canvas id="progressGauge" width="150" height="75"></canvas>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl font-bold text-gray-800 mt-5">{{ $progress }}%</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">

                <div class="pt-2 border-t">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Status</span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($progress < 30) bg-red-100 text-red-800
                            @elseif($progress < 70) bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800 @endif">
                            @if($progress < 30) Just Started @elseif($progress < 70) In Progress @else Near Complete @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Members Card -->
        <div class="bg-[#1E2023] rounded-lg shadow-sm p-6 h-fit">
            <div class="flex justify-end -mt-2"> <button class="text-white border px-2 rounded-lg"
                    onclick="openEditMember()">Edit</button></div>
            <div class="flex justify-between items-center mb-2">
                <h2 class="text-lg font-semibold text-white">Team Members</h2>
                <span class="text-sm text-gray-100">{{ $project->members->count() }} members</span>
            </div>

            <div class="space-y-3 max-h-64 overflow-y-auto">
                @foreach ($project->members as $member)
                    <div class="flex items-center p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="mr-3 flex-shrink-0">
                            @if($member->profile_img)
                                <img src="{{ asset('storage/' . $member->profile_img) }}" alt="Profile"
                                    class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-800 text-sm truncate">{{$member->f_name}} {{$member->l_name}}</p>
                            <p class="text-xs text-gray-500 truncate">{{$member->user->position}}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex gap-6 mt-5">
        <!-- Documents Card -->
        <div class="bg-red-50 rounded-lg shadow-sm p-6 h-fit">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Tasks Completion</h2>

                <table class="w-full text-sm">
                    <thead>
                    </thead>

                    <tbody>
                        @forelse ($project->activities as $activity)
                            <tr class="border-b hover:bg-gray-50 transition">
                                {{-- Activity Name --}}
                                <td class="py-2 px-3 font-medium text-gray-800">
                                    {{ $activity->activity }}
                                </td>

                                {{-- Progress Bar --}}
                                <td class="py-2 px-3">
                                    <div class="flex items-center gap-2">
                                        <progress value="{{ $activity->progress ?? 0 }}" max="100" class="w-28 h-1"></progress>
                                        <span class="text-sm text-gray-600">{{ $activity->progress ?? 0 }}%</span>
                                    </div>
                                </td>

                                {{-- Status (Paid / Unpaid / Overpaid) --}}
                                <td class="py-2 px-3 text-end">
                                    @php
                                        $price = $activity->price ?? 0;
                                        $actual = $activity->actual_price ?? 0;
                                    @endphp

                                    @if ($price == 0 && $actual == 0)
                                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-semibold">
                                            Pending
                                        </span>
                                    @elseif ($actual == $price)
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">
                                            Paid
                                        </span>
                                    @elseif ($actual < $price) <span
                                            class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-semibold">
                                            Unpaid
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-semibold">
                                            Overpaid
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-gray-500">No activities found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="teamMember" class="fixed inset-0 hidden bg-black/40 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="relative bg-white w-[95%] max-w-xl max-h-screen overflow-y-auto rounded-xl shadow-lg p-6 mt-10 mb-10">

            <div class="flex justify-center items-center mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Team Members</h2>
            </div>

            <form action="{{ route('project.update', ['id' => $project->id]) }}" method="POST">
                @csrf
                @forelse ($members as $member)
                    <label
                        class="flex items-center gap-4 p-4 mb-3 bg-slate-50 rounded-xl border border-slate-200 hover:bg-slate-100 transition">

                        <!-- Checkbox -->
                        <input type="checkbox" name="members[]" value="{{ $member->employee->id }}"
                            class="w-5 h-5 rounded border-gray-300 focus:ring-blue-500"
                            @if($project->members->contains($member->employee->id)) checked @endif>

                        <!-- Member Info -->
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-800 text-lg">
                                {{ $member->employee->f_name }} {{ $member->employee->l_name }}
                            </span>

                            <span class="text-sm text-slate-500">
                                {{ ucwords(str_replace('_', ' ', $member->position)) }}
                            </span>

                        </div>
                    </label>
                @empty
                    <p class="text-gray-500 text-center py-4">No members found.</p>
                @endforelse
                <div class="flex justify-end gap-5 mt-5">
                    <button type="button" onclick="closeEditMember()"
                        class="flex items-center bg-black rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">Cancel</button>
                    <button type="submit"
                        class="flex items-center bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditMember() {
            document.getElementById("teamMember").classList.remove("hidden");
            document.getElementById("teamMember").classList.add("flex");
        }
        function closeEditMember() {
            document.getElementById("teamMember").classList.remove("flex");
            document.getElementById("teamMember").classList.add("hidden");
        }
    </script>

    <script>
        function viewimage(url) {
            window.open(url, '_blank');
        }

        function viewdownload(url) {
            const link = document.createElement('a');
            link.href = url;
            link.download = url.split('/').pop();
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Budget Chart
            const ctx = document.getElementById('budgetChart').getContext('2d');

            const data = {
                labels: ['Equipment', 'Labors', 'Other'],
                datasets: [{
                    data: [
                        {{ $equipmentTotal ?? 0 }},
                        {{ $laborsTotal ?? 0 }},
                        {{ $otherTotal ?? 0 }}
                    ],
                    backgroundColor: ['#F87171', '#60A5FA', '#34D399'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            };

            const config = {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 10,
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': $' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            };

            new Chart(ctx, config);

            // Progress Gauge
            const progressCtx = document.getElementById('progressGauge').getContext('2d');
            const progress = {{ $progress }};

            new Chart(progressCtx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [progress, 100 - progress],
                        backgroundColor: ['#F45B1E', '#6B6B6B33'],
                        borderWidth: 0,
                        cutout: '80%',
                        rotation: -90,
                        circumference: 180
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            });
        });
    </script>

@endsection