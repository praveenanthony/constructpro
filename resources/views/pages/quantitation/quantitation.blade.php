@extends('layout.system-layout')

@section('system-layout')

<div class="flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Bill Of Quantities</p>
        <p class="text-gray-500 text-sm">Manage Bill of Quantities categories and units</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('quantitation') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="search" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                placeholder="Search projects " value="{{ request('search') }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('quantitation', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
    </div>
</div>
@php
    $colors = ['bg-red-100', 'bg-blue-100', 'bg-green-100', 'bg-yellow-100', 'bg-purple-100', 'bg-pink-100', 'bg-indigo-100', 'bg-orange-100'];
@endphp

<div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse ($projects as $project)
        @php
            $randomColor = $colors[array_rand($colors)];
        @endphp

        <a href="{{ route('quantitation.view', ['id'=>$project->id]) }}" class="{{ $randomColor }} shadow-md rounded-xl p-4 flex items-center justify-center text-center h-40 hover:shadow-lg transition">
            <h1 class="text-lg font-semibold text-gray-800">
                {{ $project->project_name }}
            </h1>
        </a>
    @empty
        <div class="col-span-4 text-center text-gray-500 py-10">
            No projects found.
        </div>
    @endforelse
</div>


@endsection
