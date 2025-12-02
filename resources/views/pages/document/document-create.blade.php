@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('documents') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
    </div>
    <form action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data" class="flex">
        @csrf

        <div class="w-full pt-10 space-y-6">
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="document_name">Document Name</label>
                    <input type="text" id="document_name" name="document_name" class="border px-2 py-1 rounded">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="document">Document</label>
                    <input type="file" id="document" name="document" class="border px-2 py-1 rounded">
                </div>
            </div>

            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="document_category">Category</label>
                    <select name="document_category" id="document_category" class="border rounded p-2 w-full" required>
                        <option value="">Select Document Category</option>
                        <option value="plan">Plan</option>
                        <option value="agreement">Agreement</option>
                        <option value="invoice">Invoice</option>
                        <option value="permit">Permit</option>
                        <option value="drawing">Drawing</option>
                    </select>
                </div>
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="project_id">Project</label>
                    <select name="project_id" id="project_id" class="border rounded p-2 w-full">
                        <option value="">Select Project</option>
                        @foreach ($projects as $project)
                        <option value="{{ $project->id }}">
                            {{ $project->project_id }} - {{ $project->project_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="created_by">Uploaded By</label>
                    <input type="text" value="{{$user}}" id="created_by" name="created_by"
                        class="border px-2 py-1 rounded focus:outline-none updated_at" readonly>
                </div>
            </div>

            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="date">Uploaded Date</label>
                    <input type="text" value="{{$date}}" id="date" name="date"
                        class="border px-2 py-1 rounded focus:outline-none updated_at">
                </div>
                <div class="flex flex-col w-1/3 gap-2"></div>
                <div class="flex flex-col w-1/3 gap-2"></div>
            </div>

            <div class="flex justify-end gap-10">
                <button type="reset"
                    class="bg-transparent rounded-md px-10 border border-black h-fit py-2 text-black mt-8">
                    Reset
                </button>
                <button type="submit"
                    class="bg-orange-500 rounded-md px-10 border border-orange-500 h-fit py-2 text-white mt-8">
                    Save
                </button>
            </div>
        </div>
    </form>

</div>

@endsection
