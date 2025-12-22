@extends('layout.system-layout')

@section('system-layout')

<div class="p-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Expenses Report</h2>
            <p class="text-sm text-gray-500">
                Project-wise expense and progress overview
            </p>
        </div>

        <a href="{{ route('reports.expenses') }}"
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
                        <th class="px-5 py-3">Activity</th>
                        <th class="px-5 py-3">Estimated</th>
                        <th class="px-5 py-3">Actual</th>
                        <th class="px-5 py-3">Progress</th>
                    </tr>
                </thead>

                <tbody class="text-sm text-gray-700">
                    @foreach ($expenses as $expense)
                    <tr class="border-t hover:bg-gray-50 transition">
                        <td class="px-5 py-3 font-medium">{{ $loop->iteration }}</td>

                        <td class="px-5 py-3 font-semibold">
                            {{ $expense->project->project_name ?? 'N/A' }}
                        </td>

                        <td class="px-5 py-3">
                            {{
                                trim(
                                    ($expense->project?->client?->f_name ?? '') . ' ' .
                                    ($expense->project?->client?->l_name ?? '')
                                ) ?: 'N/A'
                            }}
                        </td>

                        <td class="px-5 py-3">{{ $expense->activity }}</td>

                        <td class="px-5 py-3">
                            LKR {{ number_format($expense->price, 2) }}
                        </td>

                        <td class="px-5 py-3">
                            LKR {{ number_format($expense->actual_price, 2) }}
                        </td>

                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-orange-500 h-2 rounded-full"
                                         style="width: {{ $expense->progress }}%"></div>
                                </div>
                                <span class="text-xs font-semibold">
                                    {{ $expense->progress }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
