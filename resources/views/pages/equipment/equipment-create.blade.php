@extends('layout.system-layout')

@section('system-layout')

<div>
    <div class="mr-10 flex gap-8 justify-between">
        <div class="mr-10 flex gap-8">
            <div class="pb-2 border-b border-gray-300">
                <a href="{{ route('equipments') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
            </div>

            <label for="" class="text-lg text-black font-semibold">Add New Equipment</label>
        </div>

        <div class="flex gap-8">

            <!-- Link -->
            <a href="{{ route('equipment.names') }}" class="flex border-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-orange-500 justify-end">
                Name List
            </a>
        </div>

    </div>
    <form action="{{ route('equipment.store') }}" method="POST" enctype="multipart/form-data" class="flex">
        @csrf
        <div class="w-[20%] h-screen flex flex-col items-center mt-10 border-r">
            <!-- Preview image -->
            <img id="previewImage" src="{{ asset('images/upload.png') }}" alt="Preview" class="rounded-full w-40 h-40">
            <input type="file" id="imageInput" name="equipment_img" hidden accept="image/*">
            <button type="button" onclick="document.getElementById('imageInput').click();"
                class="flex bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white mt-8">
                Upload New Photo
            </button>
        </div>

        <div class="w-[80%] p-10 space-y-6">
            <!-- Row 1: Equipment Name + Equipment Model -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="equipment_name_id">Equipment Name</label>
                    <select name="equipment_name_id" id="equipment_name_id" class="border border-gray-400 rounded px-2 py-1">
                        <option value="" selected disabled>-- Select Equipment --</option>
                        @forelse ($names as $name)
                        <option value="{{ $name->id }}">{{ $name->name }}</option>
                        @empty
                        <option value="" disabled>No equipment found</option>
                        @endforelse
                    </select>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="equipment_model">Equipment Model</label>
                    <input type="text" id="equipment_model" name="equipment_model"
                        class="border border-gray-400 px-2 py-1 rounded">
                </div>
            </div>

            <!-- Row 2: Borrow Date + Quantity -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="number">ID / Number (Uniq)</label>
                    <input type="text" id="number" name="number" class="border border-gray-400 px-2 py-1 rounded">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="borrow_date">Borrow Date</label>
                    <input type="date" id="borrow_date" name="borrow_date"
                        class="border border-gray-400 px-2 py-1 rounded">
                </div>
            </div>

            <!-- Row 3: Price + Condition -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" class="border border-gray-400 px-2 py-1 rounded">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="condition">Condition</label>
                    <select name="equipment_condition" id="equipment_condition"
                        class="border border-gray-400 rounded px-2 py-1">
                        <option value="Excellent">Excellent</option>
                        <option value="Good">Good</option>
                        <option value="Poor">Poor</option>
                        <option value="Broken">Broken</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-10">
                <button type="reset"
                    class="bg-transparent rounded-md px-10 border border-black h-fit py-2 text-black mt-5">
                    Reset
                </button>
                <button type="submit"
                    class="bg-orange-500 rounded-md px-10 border border-orange-500 h-fit py-2 text-white mt-5">
                    Save
                </button>
            </div>
        </div>
    </form>

    <script>
        // Preview uploaded image
        document.getElementById('imageInput').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('previewImage').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Reset preview image on reset button click
        document.getElementById("resetBtn").addEventListener("click", function () {
            document.getElementById("previewImage").src = "{{ asset('images/upload.png') }}";
        });
    </script>
</div>

@endsection
