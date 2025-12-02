@extends('layout.system-layout')

@section('system-layout')

<div>
    <div class="mr-10 flex gap-8 justify-between">
        <div class="mr-10 flex gap-8">
            <div class="pb-2 border-b border-gray-300">
                <a href="{{ route('equipments') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
            </div>

            <label for="" class="text-lg text-black font-semibold">View Equipment</label>
        </div>

        <div class="flex gap-8">
            <!-- Link -->
            <a href="{{ route('equipment.names') }}"
                class="flex border-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-orange-500 justify-end">
                Name List
            </a>
        </div>

    </div>
    <form action="{{ route('equipment.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{$equipment->id}}">
        <div class="flex">
            <div class="w-[20%] flex flex-col items-center mt-10 border-r">
                <!-- Preview image -->
                <img id="previewImage"
                    src="{{ $equipment->equipment_img ? asset('storage/' . $equipment->equipment_img) : asset('images/upload.png') }}"
                    alt="{{$equipment->equipment_img}}" class="rounded-full w-40 h-40">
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
                        <select name="equipment_name_id" id="equipment_name_id"
                            class="border border-gray-400 rounded px-2 py-1">
                            <option value="" disabled>-- Select Equipment --</option>
                            @forelse ($names as $name)
                            <option value="{{ $name->id }}" {{ $equipment->equipment_name_id == $name->id ? 'selected' :
                                '' }}>
                                {{ $name->name }}
                            </option>
                            @empty
                            <option value="" disabled>No equipment found</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="equipment_model">Equipment Model</label>
                        <input type="text" id="equipment_model" name="equipment_model"
                            value="{{ $equipment->equipment_model }}" class="border border-gray-400 px-2 py-1 rounded">
                    </div>
                </div>

                <!-- Row 2: Borrow Date + Quantity -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="number">ID / Number (Uniq)</label>
                        <input type="text" id="number" name="number" value="{{$equipment->number}}"
                            class="border border-gray-400 px-2 py-1 rounded">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="borrow_date">Borrow Date</label>
                        <input type="date" id="borrow_date" name="borrow_date" value="{{$equipment->borrow_date}}"
                            class="border border-gray-400 px-2 py-1 rounded">
                    </div>
                </div>

                <!-- Row 3: Price + Condition -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" value="{{$equipment->price}}"
                            class="border border-gray-400 px-2 py-1 rounded">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="condition">Condition</label>
                        <select name="equipment_condition" id="equipment_condition"
                            class="border border-gray-400 rounded px-2 py-1">
                            <option value="Excellent" {{ old('equipment_condition', $equipment->equipment_condition ??
                                '') == 'Excellent' ? 'selected' : '' }}>Excellent</option>
                            <option value="Good" {{ old('equipment_condition', $equipment->equipment_condition ?? '') ==
                                'Good' ? 'selected' : '' }}>Good</option>
                            <option value="Poor" {{ old('equipment_condition', $equipment->equipment_condition ?? '') ==
                                'Poor' ? 'selected' : '' }}>Poor</option>
                            <option value="Broken" {{ old('equipment_condition', $equipment->equipment_condition ?? '')
                                == 'Broken' ? 'selected' : '' }}>Broken</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between px-6 mt-10">
            <div>
                <a href="{{ route('equipment.delete', ['id'=>$equipment->id]) }}"
                    class="bg-white rounded-md px-5 border border-orange-500 h-fit py-2 text-orange-500 flex justify-between gap-5 whitespace-nowrap">
                    <p>X</p>
                    <p>Delete Equipment</p>
                </a>
            </div>
            <div class="flex gap-10">
                <button type="submit"
                    class="bg-orange-500 rounded-md px-10 border border-orange-500 h-fit py-2 text-white">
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
