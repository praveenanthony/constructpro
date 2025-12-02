@extends('layout.system-layout')

@section('system-layout')

<div class="border-b pb-5 border-gray-500">
    <div class="flex w-full gap-8">
        <!-- Total Documents -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Documents</h3>
            <p class="text-xs text-gray-500 mt-1">{{$totalDocuments}}</p>
        </div>

        <!-- This Week -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">This Week</h3>
            <p class="text-xs text-gray-500 mt-1">{{$documentsThisWeek}}</p>
        </div>
        <div class="w-1/4 h-5 bg-transparent"></div>
        <div class="w-1/4 h-5 bg-transparent"></div>
    </div>
</div>
<div class="mt-8 flex w-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Documents</p>
        <p class="text-gray-500 text-sm">View and manage document</p>
    </div>
    <div class="w-2/3 flex gap-5 items-end justify-end">
        <form method="GET" action="{{ route('documents') }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            @csrf
            <img class="w-5 h-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
            <input type="text" name="search" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                placeholder="Search documents" value="{{ request('search') }}">
            <button class="flex bg-transparent rounded-md px-4 gap-2 border">
                <img class="w-5 h-5" src="{{ asset('icons/filter.png') }}" alt="">
                Filter
            </button>
        </form>

        @php
        $currentSort = request('sort', 'desc'); // default desc
        $newSort = $currentSort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('documents', array_merge(request()->all(), ['sort' => $newSort])) }}"
            class="flex items-center bg-transparent rounded-md px-4 gap-2 border h-fit py-1">
            <img class="w-5 h-5 rotate-{{ $currentSort === 'asc' ? '180' : '0' }}" src="{{ asset('icons/sort.png') }}"
                alt="">
            Sort
        </a>
        <a href="{{ route('document.add') }}"
        </a>
    </div>
</div>
<table class="mt-10 w-full border-collapse border">
    <thead class="bg-gray-100 border-b">
        <tr>
            <th class="px-4 py-2 text-left">Title</th>
            <th class="px-4 py-2 text-left">Type</th>
            <th class="px-4 py-2 text-left">Project</th>
            <th class="px-4 py-2 text-left">Uploaded By</th>
            <th class="px-4 py-2 text-left">Updated Date</th>
            <th class="px-4 py-2 text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($documents as $document)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">
                {{ $document->document_name }}
            </td>
            <td class="px-4 py-2 font-medium">
                {{ $document->document_type }}
            </td>
            <td class="px-4 py-2 font-medium">
                {{ $document->project->project_name }}
            </td>
            <td class="px-4 py-2 font-medium">
                {{ $document->creator->f_name . ' ' . $document->creator->l_name }}
            </td>
            <td class="px-4 py-2 font-medium">
                {{ $document->created_at->format('Y.m.d') }}
            </td>
            <td class="px-4 py-2 font-medium flex justify-center items-center space-x-2">
                <!-- View -->
                <button type="button" onclick="viewimage('{{ asset('storage/' . $document->document_path) }}')">
                    <img src="{{ asset('icons/View.png') }}" alt="View" class="h-5 w-5">
                </button>

                <!-- Download -->
                <button type="button" onclick="viewdownload('{{ asset('storage/' . $document->document_path) }}')">
                    <img src="{{ asset('icons/download_1.png') }}" alt="Download" class="h-5 w-5">
                </button>

                <!-- Edit -->
                <a href="{{ route('document.view', ['id'=>$document->id]) }}" class="flex justify-center items-center">
                    <img src="{{ asset('icons/edit.png') }}" alt="Edit" class="h-5 w-5">
                </a>

                <!-- Delete -->
                <a href="{{ route('document.delete', ['id'=>$document->id]) }}"
                    class="flex justify-center items-center">
                    <img src="{{ asset('icons/Delete.png') }}" alt="Delete" class="h-5 w-5">
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                No documents found.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination (if using paginate in controller) -->
<div class="mt-4">
    {{ $documents->links() }}
</div>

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
</script>

@endsection
