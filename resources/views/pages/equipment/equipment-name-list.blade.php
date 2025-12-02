@extends('layout.system-layout')

@section('system-layout')

<div class="flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Equipment Names</p>
        <p class="text-gray-500 text-sm">View and manage equipment names</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('equipment.names') }}"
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

        <a href="{{ route('equipment.names', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>

        <!-- Button -->
        <button type="button" onclick="openModal()"
            class="flex bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-end whitespace-nowrap">
            New Name
        </button>
    </div>


    <!-- Modal -->
    <!-- Modal -->
    <div id="equipmentModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-96 p-6 relative">
            <!-- Close Button -->
            <button type="button" onclick="closeModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black">
                ✕
            </button>

            <h2 id="modalTitle" class="text-lg font-bold mb-4">Add New Equipment</h2>

            <form id="equipmentForm" action="{{ route('equipment.name') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="equipmentId"> <!-- hidden for edit -->

                <div class="mb-4">
                    <label for="equipmentName" class="block text-sm font-medium text-gray-700">Equipment Name</label>
                    <input type="text" id="equipmentName" name="name"
                        class="w-full mt-1 border border-gray-400 rounded-lg px-3 py-1" />
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-orange-500 text-white">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').innerText = "Add New Equipment";
            document.getElementById('equipmentForm').action = "{{ route('equipment.name') }}";
            document.getElementById('equipmentId').value = "";
            document.getElementById('equipmentName').value = "";
            document.getElementById('equipmentModal').classList.remove('hidden');
        }

        function openEditModal(id, name) {
            document.getElementById('modalTitle').innerText = "Edit Equipment";
            document.getElementById('equipmentForm').action = "/equipment-name/update/" + id; // update route
            document.getElementById('equipmentId').value = id;
            document.getElementById('equipmentName').value = name;
            document.getElementById('equipmentModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('equipmentModal').classList.add('hidden');
        }

    </script>
</div>

<table class="mt-10 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">#</th>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Count</th>
            <th class="px-4 py-2 text-left">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($nameLists as $index => $nameList)
        <tr class="border-b hover:bg-gray-50">

            <!-- Auto Increment ID -->
            <td class="px-4 py-2 font-medium">
                {{ $index + 1 }}
            </td>

            <!-- Equipment Name -->
            <td class="px-4 py-2 font-medium">
                {{ $nameList->name }}
            </td>

            <!-- Equipment Count -->
            <td class="px-4 py-2 font-medium">
                {{ $nameList->equipments->count() }}
            </td>

            <!-- Action -->
            <!-- Action -->
            <td class="px-4 py-2 gap-5 flex">
                <button type="button" class="text-blue-600 hover:underline"
                    onclick="openEditModal({{ $nameList->id }}, '{{ $nameList->name }}')">
                    Edit
                </button>
                <a href="{{ route('equipment.name.delete', $nameList->id) }}"
                    class="text-red-600 hover:underline">Delete</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                No equipments found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination (if using paginate in controller) -->
<div class="mt-4">
    {{ $nameLists->links() }}
</div>


@endsection
