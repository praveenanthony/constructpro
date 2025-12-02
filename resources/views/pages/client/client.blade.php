@extends('layout.system-layout')

@section('system-layout')

<div class="flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Clients</p>
        <p class="text-gray-500 text-sm">View and manage clients</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('clients') }}"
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

        <a href="{{ route('clients', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
        <a href="{{ route('client.add') }}"
            class="flex bg-orange-500  rounded-md px-4 gap-2 border h-fit py-2 text-white">
            <img class="w-5 h-5" src="{{ asset('icons/Add User.png') }}" alt="">
            Add New Client
        </a>
    </div>
</div>
<table class="mt-10 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">Profile</th>
            <th class="px-4 py-2 text-left">ID</th>
            <th class="px-4 py-2 text-left">Full Name</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Contact Number</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($clients as $client)
        <tr class="border-b hover:bg-gray-50">
            <!-- Profile -->
            <td class="px-4 py-2">
                @if($client->profile_img)
                <img src="{{ asset('storage/' . $client->profile_img) }}" alt="Profile"
                    class="w-12 h-12 rounded-full object-cover">
                @else
                <img src="{{ asset('images/upload.png') }}" alt="Profile" class="w-12 h-12 rounded-full object-cover">
                @endif
            </td>

            <!-- ID -->
            <td class="px-4 py-2 font-medium">
                {{ $client->client_id }}
            </td>

            <!-- Full Name -->
            <td class="px-4 py-2">
                {{ $client->f_name }} {{ $client->l_name }}
            </td>

            <!-- Email -->
            <td class="px-4 py-2">
                {{ $client->user->email }}
            </td>

            <!-- Primary Contact -->
            <td class="px-4 py-2">
                {{ $client->primary_contact }}
            </td>

            <!-- Action -->
            <td class="px-4 py-2 text-center">
                <a href="{{ route('client.view', $client->id) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                No clients found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination (if using paginate in controller) -->
<div class="mt-4">
    {{ $clients->links() }}
</div>

@endsection
