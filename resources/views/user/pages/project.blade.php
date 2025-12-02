@extends('user.layout.layout')

@section('user-layout')
<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold text-orange-500">Projects</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('user.project') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="search" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                placeholder="Search projects" value="{{ $search ?? '' }}">
            <input type="hidden" name="sort" value="{{ $sort ?? 'desc' }}">
            <button type="submit" class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('user.project', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
    </div>
</div>
<table class="mt-5 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">Project Name</th>
            <th class="px-4 py-2 text-left"> Client Name</th>
            <th class="px-4 py-2 text-left">Supervisor</th>
            <th class="px-4 py-2 text-left">Start Date</th>
            <th class="px-4 py-2 text-left">End Date</th>
            <th class="px-4 py-2 text-left">Progress</th>
            <th class="px-4 py-2 text-left">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($projects as $project)
        @php
        $progress = $project->activities
        ->whereNotIn('activity', ['Equipment', 'Labors']);

        $otherActualCont = $progress->count();
        $otherActualprogess = $progress->sum('progress');

        $progressValue = round($otherActualprogess / $otherActualCont, 2);
        @endphp
        <tr class="border-b hover:bg-gray-50">

            <!-- Full Name -->
            <td class="px-4 py-2"> {{ $project->project_name }} </td>
            <td class="px-4 py-2"> {{ $project->client->l_name }} </td>
            <td class="px-4 py-2"> {{ optional($project->members->first())->l_name ?? '-' }} </td>
            <td class="px-4 py-2"> {{ $project->start_date }} </td>
            <td class="px-4 py-2"> {{ $project->finish_date }} </td>
            <td class="px-4 py-2">
                <progress value="{{$progressValue}}" max="100" class="w-24 h-1"></progress>
                {{number_format($progressValue,2)}}%
            </td>
            <!-- Action -->
            <td class="px-4 py-2 text-left">
                <a href="{{ route('user.project.view', ['id'=>$project->id]) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                No project found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
