@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('employees') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
    </div>
    <form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data" class="flex">
        @csrf
        <div class="w-[20%] h-screen flex flex-col items-center mt-10 border-r">
            <!-- Preview image -->
            <img id="previewImage" src="{{ asset('images/upload.png') }}" alt="Preview" class="rounded-full w-40 h-40">
            <input type="file" id="imageInput" name="profile_img" hidden accept="image/*">
            <button type="button" onclick="document.getElementById('imageInput').click();"
                class="flex bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white mt-8">
                Upload New Photo
            </button>
        </div>

        <div class="w-[80%] px-10 space-y-6">
            <!-- Row 1: First + Last Name -->
            <div class="w-full bg-orange-200 px-2 py-1 font-semibold">General Information</div>
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic_no">National Identity Card No.</label>
                    <input type="text" id="nic_no" name="nic_no" class="border px-2 py-1 rounded" required
                        pattern="([0-9]{9}[VvXx]|[0-9]{12})"
                        title="Enter 9 digits followed by V/X or 12 digits (new NIC)">

                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="f_name">First Name</label>
                    <input type="text" id="f_name" name="f_name" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 2: Date of Birth + Address -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="l_name">Last Name</label>
                    <input type="text" id="l_name" name="l_name" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 3: Primary + Secondary Contact -->
            <div class="flex w-full gap-10 items-center">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="gender">Gender</label>
                    <div class="flex gap-10">
                        <div class="flex gap-2">
                            <input type="radio" id="gender_male" name="gender" value="male" required>
                            <label for="gender_male">Male</label>
                        </div>
                        <div class="flex gap-2">
                            <input type="radio" id="gender_female" name="gender" value="female" required>
                            <label for="gender_female">Female</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: NIC No + NIC Address -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="primary_contact">Primary Contact Number</label>
                    <input type="tel" id="primary_contact" name="primary_contact" class="border px-2 py-1 rounded"
                        required pattern="[0-9]{10}">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="secondary_contact">Secondary Contact Number</label>
                    <input type="tel" id="secondary_contact" name="secondary_contact" class="border px-2 py-1 rounded"
                        pattern="[0-9]{10}">
                </div>
            </div>

            <!-- Row 5: Email -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 6: Documents -->
            <div class="w-full bg-orange-200 px-2 py-1 font-semibold">Documents & Attachments</div>
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic_img">National Identity Card</label>
                    <input type="file" id="nic_img" name="nic_img" class="border px-2 py-1 rounded">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="bank_img">Bank Book</label>
                    <input type="file" id="bank_img" name="bank_img" class="border px-2 py-1 rounded">
                </div>
            </div>

            <div class="flex w-full gap-10">
                <div class="flex flex-col w-full gap-2">
                    <label for="note">Notes</label>
                    <textarea class="border px-2 py-1 rounded" name="note" id="note" cols="30" rows="5"
                    ></textarea>
                </div>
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
