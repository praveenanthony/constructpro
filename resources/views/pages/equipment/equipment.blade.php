@extends('layout.system-layout')

@section('system-layout')

<div class="border-b pb-5 border-gray-500">
    <div class="flex w-full gap-8">
        <!-- Current Value of Items -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-gray-700">Current Value of Items</h3>
            <p class="text-xl font-semibold text-black mt-1">{{ $totalValue }}</p>
        </div>

        <!-- Active Items -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-gray-700">Active Items</h3>
            <p class="text-xl font-semibold text-black mt-1">{{ $activeCount }}</p>
        </div>

        <div class="w-1/4 h-5 bg-transparent"></div>
    </div>
</div>
<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Equipment</p>
        <p class="text-gray-500 text-sm">View and manage equipment</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('equipments') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="search" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                placeholder="Search employee name" value="{{ request('search') }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('equipments', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
        <a href="{{ route('equipment.add') }}"
            class="flex bg-orange-500  rounded-md px-4 gap-2 border h-fit py-2 text-white">
            <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
            Add New Equipment
        </a>
    </div>
</div>
<table class="mt-10 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">Image</th>
            <th class="px-4 py-2 text-left">ID / Number</th>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Model</th>
            <th class="px-4 py-2 text-left">Borrow Date</th>
            <th class="px-4 py-2 text-left">Condition</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($equipments as $equipment)
        <tr class="border-b hover:bg-gray-50">
            <!-- Profile -->
            <td class="px-4 py-2">
                @if($equipment->equipment_img)
                <img src="{{ asset('storage/' . $equipment->equipment_img) }}" alt="Profile"
                    class="w-12 h-12 rounded-full object-cover">
                @else
                <img src="{{ asset('images/upload.png') }}" alt="Profile" class="w-12 h-12 rounded-full object-cover">
                @endif
            </td>

            <!-- ID -->
            <td class="px-4 py-2 font-medium">
                {{ $equipment->number }}
            </td>

            <!-- Name -->
            <td class="px-4 py-2">
                {{ $equipment->name->name }}
            </td>

            <!-- Model -->
            <td class="px-4 py-2 capitalize">
                {{ $equipment->equipment_model }}
            </td>

            <!-- borrow date -->
            <td class="px-4 py-2">
                {{ $equipment->borrow_date }}
            </td>

            <!-- equipment condition -->
            <td class="px-4 py-2">
                <span class="
                    @if($equipment->equipment_condition === 'Excellent') text-green-600 font-semibold
                    @elseif($equipment->equipment_condition === 'Good') text-yellow-500 font-semibold
                    @elseif($equipment->equipment_condition === 'Poor') text-blue-500 font-semibold
                    @elseif($equipment->equipment_condition === 'Broken') text-red-600 font-semibold
                    @endif
                ">
                    {{ $equipment->equipment_condition }}
                </span>
            </td>

            <!-- Action -->
            <td class="px-4 py-2 text-center">
                <a href="{{ route('equipment.view', $equipment->id) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                No equipments found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination (if using paginate in controller) -->
<div class="mt-4">
    {{ $equipments->links() }}
</div>


@endsection
