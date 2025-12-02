@extends('layout.system-layout')

@section('system-layout')

<div class="flex gap-8 justify-between">
    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
            <a href="{{ route('quantitation') }}" class="font-semibold text-sm w-fit h-fit">Back</a>
        </div>

        <div class="flex flex-col">
            <label for="" class="text-lg text-orange-500 font-semibold">{{$project->project_name}}</label>
        </div>
    </div>

    <div class="flex gap-8">
        <button onclick="boqOpenModel()"
            class="flex items-center bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
            <img class="w-5 h-5" src="{{ asset('icons/boq.png') }}" alt="">
            <span>Add New BOQ</span>
        </button>
    </div>
</div>

<div class="mt-6">
    <h2 class="font-semibold text-lg mb-3 text-gray-800">Budget Plan</h2>

    <div class="bg-white p-4 rounded-xl shadow-md border border-gray-100 w-full md:w-fit">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

            <!-- Excel Icon + File Info -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('icons/excel.png') }}" alt="Excel Icon" class="w-10 h-10">
                <div>
                    <p class="font-medium text-gray-700">
                        {{ isset($expected) ? ($expected->document_name . '.' . $expected->document_type) : 'No
                        Document' }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Uploaded by <span class="font-medium text-gray-700">
                            {{ isset($expected->creator) ? ($expected->creator->f_name . ' ' .
                            $expected->creator->l_name) : '-' }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Download Button -->
            @if(isset($expected))
            <button type="button" onclick="viewdownload('{{ asset('storage/' . $expected->document_path) }}')"
                class="flex items-center gap-2 bg-gray-50 text-black px-3 py-2 rounded-lg shadow-sm hover:bg-gray-100 transition">
                <img src="{{ asset('icons/download_1.png') }}" alt="Download" class="h-5 w-5">
                <span class="text-sm font-medium">Download</span>
            </button>
            @endif
        </div>

        <!-- Meta Info -->
        <div class="mt-3 flex flex-col sm:flex-row sm:gap-8 text-sm text-gray-600">
            <p>
                <span class="font-semibold">Quantity Surveyor:</span>
                {{ isset($expected->creator) ? ($expected->creator->f_name . ' ' . $expected->creator->l_name) : '-' }}
            </p>
            <p>
                <span class="font-semibold">Upload Date:</span>
                {{ isset($expected) ? $expected->updated_at->format('Y.m.d') : '-' }}
            </p>
        </div>
    </div>
</div>


<div class="border-gray-500 mt-8">
    <div class="flex w-full gap-8">
        <!-- Total Allocated Budget -->
        <div class="p-4 w-1/4 bg-[#F45B1E12] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-gray-700">Total Allocated Budget</h3>
            <p class="text-xl font-semibold text-black mt-1">
                {{ number_format($project->estimated_value ?? 0, 2) }}
            </p>
        </div>

        <!-- Total Spent Amount -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-gray-700">Total Spent Amount</h3>
            <p class="text-xl font-semibold text-black mt-1">
                {{ number_format($project->actual_value ?? 0, 2) }}
            </p>
        </div>

        <!-- Remaining Budget -->
        <div class="p-4 w-1/4 bg-[#F45B1E12] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-gray-700">Remaining Budget</h3>
            <p class="text-xl font-semibold text-black mt-1">
                {{ number_format(($project->estimated_value ?? 0) - ($project->actual_value ?? 0), 2) }}
            </p>
        </div>

        <div class="w-1/4 h-5 bg-transparent"></div>
    </div>
</div>

<div class="mt-8">
    <table class="mt-5 w-full border-collapse border rounded-lg overflow-hidden">
        <thead class="bg-gray-100 border-b">
            <tr>
                <th class="px-4 py-2 text-left">Category Name</th>
                <th class="px-4 py-2 text-right">Allocated Budget</th>
                <th class="px-4 py-2 text-right">Spent Amount</th>
                <th class="px-4 py-2 text-right">Remaining Budget</th>
                <th class="px-4 py-2 text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($project->activities as $activity)
            @php
            $allocated = $activity->price ?? 0;
            $spent = $activity->actual_price ?? 0;
            $remaining = $allocated - $spent;
            $status = $remaining > 0 ? 'Under Budget' : ($remaining < 0 ? 'Over Budget' : 'On Budget' );
                $statusColor=$remaining> 0
                ? 'bg-green-100 text-green-700'
                : ($remaining < 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' ); @endphp <tr
                    class="border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-2 text-gray-800">{{ $activity->activity }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($allocated, 2) }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($spent, 2) }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($remaining, 2) }}</td>
                    <td class="px-4 py-2 text-center">
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColor }}">
                            {{ $status }}
                        </span>
                    </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            No activities found for this project.
                        </td>
                    </tr>
                    @endforelse
        </tbody>
    </table>
</div>

<div id="boqModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-lg w-96 p-6 relative">
        <!-- Close Button -->
        <button type="button" onclick="boqCloseModal()" class="absolute top-2 right-2 text-gray-500 hover:text-black">
            ✕
        </button>

        <h2 class="text-lg font-bold mb-4 text-center text-orange-500">Bill Of Quantities</h2>

        <form action="{{ route('projects.upload_expenses') }}" method="POST" enctype="multipart/form-data" class="">
            @csrf
            <input type="hidden" name="id" id="equipmentId" value="{{$project->id}}"> <!-- hidden for edit -->

            <div class="mb-4">
                <label for="expenses_file" class="block text-sm font-medium text-gray-700">Budget Plan</label>
                <input type="file" id="expenses_file" name="expenses_file"
                    class="w-full mt-1 border border-gray-400 rounded-lg px-3 py-1" />
            </div>

            <div class="flex justify-center">
                <button class="flex gap-2 bg-black rounded-lg px-4 py-2 text-white">
                    <img src="{{ asset('icons/upload_1.png') }}" alt="">
                    Upload
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    function boqOpenModel() {
        document.getElementById('boqModal').classList.remove('hidden');
    }

    function boqCloseModal() {
        document.getElementById('boqModal').classList.add('hidden');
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
