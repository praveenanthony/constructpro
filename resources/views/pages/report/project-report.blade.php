@extends('layout.system-layout')

@section('system-layout')

<div class="p-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Project Report</h2>
            <p class="text-sm text-gray-500">Overview of all registered projects</p>
        </div>

        <a href="{{ route('reports.project') }}"
           class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-full font-semibold shadow-lg transition">
            Download PDF
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 sticky top-0 z-10">
                    <tr class="text-left text-sm font-semibold text-gray-700">
                        <th class="px-5 py-3">#</th>
                        <th class="px-5 py-3">Project</th>
                        <th class="px-5 py-3">Client</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Start Date</th>
                        <th class="px-5 py-3">Finish Date</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="text-sm text-gray-700">
                    @foreach ($projects as $project)
                    <tr class="border-t hover:bg-gray-50 transition">
                        <td class="px-5 py-3 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3 font-semibold">
                            {{ $project->project_name }}
                        </td>
                        <td class="px-5 py-3">
                            {{ $project->client->f_name ?? '' }}
                            {{ $project->client->l_name ?? '' }}
                        </td>
                        <td class="px-5 py-3">{{ $project->project_type }}</td>
                        <td class="px-5 py-3">
                            {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-3">
                            {{ \Carbon\Carbon::parse($project->finish_date)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($project->status === 'Completed') bg-green-100 text-green-700
                                @elseif($project->status === 'In Progress') bg-blue-100 text-blue-700
                                @else bg-gray-100 text-gray-700
                                @endif">
                                {{ $project->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
