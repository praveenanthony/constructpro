@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('employees') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>

        <label for="" class="text-lg text-black font-semibold">Add New Employee</label>
    </div>
    <form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data" class="flex">
        @csrf
        <div class="w-[20%] flex flex-col items-center mt-10 border-r">
            <!-- Preview image -->
            <img id="previewImage" src="{{ asset('images/upload.png') }}" alt="Preview" class="rounded-full w-40 h-40">
            <input type="file" id="imageInput" name="profile_img" hidden accept="image/*">
            <button type="button" onclick="document.getElementById('imageInput').click();"
                class="flex bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white mt-8">
                Upload New Photo
            </button>
        </div>

        <div class="w-[80%] p-10 space-y-6">
            <!-- Row 1: First + Last Name -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="f_name">First Name</label>
                    <input type="text" id="f_name" name="f_name" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="l_name">Last Name</label>
                    <input type="text" id="l_name" name="l_name" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 2: Date of Birth + Address -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 3: Primary + Secondary Contact -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="primary_contact">Primary Contact Number</label>
                    <input type="tel" id="primary_contact" name="primary_contact" class="border px-2 py-1 rounded"
                        pattern="[0-9]{10}" required title="Enter 10 digit contact number">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="secondary_contact">Secondary Contact Number</label>
                    <input type="tel" id="secondary_contact" name="secondary_contact" class="border px-2 py-1 rounded"
                        pattern="[0-9]{10}" title="Enter 10 digit contact number">
                </div>
            </div>

            <!-- Row 4: NIC No + NIC Address -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic">National Identity Card No.</label>
                    <input type="text" id="nic" name="nic" class="border px-2 py-1 rounded" required
                        pattern="([0-9]{9}[VvXx]|[0-9]{12})"
                        title="Enter 9 digits + V/X (old NIC) or 12 digits (new NIC)">
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic_address">NIC Address</label>
                    <input type="text" id="nic_address" name="nic_address" class="border px-2 py-1 rounded" required>
                </div>
            </div>

            <!-- Row 5: Hire Date + Position -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="hire_date">Hire Date</label>
                    <input type="date" id="hire_date" name="hire_date" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="position">Position</label>
                    <select id="position" name="position" class="border px-2 py-1 rounded w-full" required>
                        <option value="">-- Select Position --</option>
                        <option value="admin">Admin</option>
                        <option value="quality_supervisor">Quality Supervisor</option>
                        <option value="supervisor">Supervisor</option>
                    </select>
                </div>
            </div>

            <!-- Row 6: Email + Password -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="border px-2 py-1 rounded" required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="border px-2 py-1 rounded" required
                        minlength="6" title="Password must be at least 6 characters">
                </div>
            </div>

            <!-- Row 7: NIC Front + NIC Back Images -->
            <div class="flex w-full gap-10">
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic_front_image">NIC Front Image</label>
                    <input type="file" id="nic_front_image" name="nic_front_image" class="border px-2 py-1 rounded"
                        required>
                </div>
                <div class="flex flex-col w-1/2 gap-2">
                    <label for="nic_back_image">NIC Back Image</label>
                    <input type="file" id="nic_back_image" name="nic_back_image" class="border px-2 py-1 rounded"
                        required>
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
        const today = new Date().toISOString().split('T')[0]; // YYYY-MM-DD format

        const dobInput = document.getElementById('dob');
        dobInput.setAttribute('max', today);

        const hireDateInput = document.getElementById('hire_date');
        hireDateInput.setAttribute('max', today);
    </script>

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
