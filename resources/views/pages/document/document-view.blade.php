@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('documents') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
    </div>
    <form action="{{ route('document.update') }}" method="POST" enctype="multipart/form-data" class="flex">
        @csrf

        <input type="hidden" id="id" name="id" value="{{ $document->id }}"
            class="border px-2 py-1 rounded focus:outline-none">

        <div class="w-full pt-10 space-y-6">
            <div class="flex w-full gap-10">
                <!-- Document Name -->
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="document_name">Document Name</label>
                    <input type="text" id="document_name" name="document_name" value="{{ $document->document_name }}"
                        class="border px-2 py-1 rounded focus:outline-none">
                </div>

                <!-- Document File -->
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="document">Document</label>
                    <input type="file" id="document" name="document"
                        class="border px-2 py-1 rounded focus:outline-none">
                </div>
            </div>

            <div class="flex w-full gap-10">
                <!-- Category -->
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="document_category">Category</label>
                    <select name="document_category" id="document_category" class="border rounded p-2 w-full" required>
                        <option value="plan" {{ $document->document_category == 'plan' ? 'selected' : '' }}>Plan
                        </option>
                        <option value="agreement" {{ $document->document_category == 'agreement' ? 'selected' : ''
                            }}>Agreement</option>
                        <option value="invoice" {{ $document->document_category == 'invoice' ? 'selected' : ''
                            }}>Invoice</option>
                        <option value="permit" {{ $document->document_category == 'permit' ? 'selected' : '' }}>Permit
                        </option>
                        <option value="drawing" {{ $document->document_category == 'drawing' ? 'selected' : ''
                            }}>Drawing</option>
                    </select>
                </div>

                <!-- Project -->
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="project_id">Project</label>
                    <select name="project_id" id="project_id" class="border rounded p-2 w-full">
                        @foreach ($projects as $project)
                        <option value="{{ $project->id }}" {{ $project->id == $document->project_id ? 'selected' : ''
                            }}>
                            {{ $project->id }} - {{ $project->project_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Uploaded By -->
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="created_by">Uploaded By</label>
                    <input type="text" value="{{ $document->creator->f_name . ' ' . $document->creator->l_name }}"
                        id="created_by" name="created_by"
                        class="border px-2 py-1 rounded focus:outline-none bg-gray-100" readonly>
                </div>
            </div>

            <div class="flex w-full gap-10">
                <!-- Uploaded Date -->
                <div class="flex flex-col w-1/3 gap-2">
                    <label for="date">Uploaded Date</label>
                    <input type="text" value="{{ $document->updated_at->format('Y.m.d') }}" id="date" name="date"
                        class="border px-2 py-1 rounded focus:outline-none bg-gray-100" readonly>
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
