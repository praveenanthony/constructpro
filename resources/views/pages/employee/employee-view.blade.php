@extends('layout.system-layout')

@section('system-layout')

<div>
    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('employees') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
    </div>

    <form action="{{ route('employee.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{$employee->id}}">
        <div class="flex">
            <div class="w-[20%] flex flex-col items-center mt-10 border-r">
                <!-- Preview image -->
                <button type="button" onclick="document.getElementById('imageInput').click();" class="flex gap-2 h-fit">
                    <img id="previewImage"
                        src="{{ $employee->profile_img ? asset('storage/' . $employee->profile_img) : asset('images/upload.png') }}"
                        alt="{{$employee->profile_img}}" class="rounded-full w-40 h-40">
                </button>
                <input type="file" id="imageInput" name="profile_img" hidden accept="image/*">

                <div class="justify-items-center">
                    <p class="mt-10 font-semibold">{{$employee->f_name . ' ' . $employee->l_name}}</p>
                    <p class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $employee->position)) }}</p>

                    <button class="mt-10 py-2 rounded flex items-center justify-center gap-2 text-sm wh" type="button"
                        onclick="openChatModal()">
                        <img class="h-5" src="{{ asset('icons/chat_1.png') }}" alt="">
                        Chat with {{ ucfirst(str_replace('_', ' ', $employee->user->position)) }}
                    </button>
                </div>
            </div>

            <div class="w-[80%] px-10 pt-10 space-y-6">
                <!-- Row 1: First + Last Name -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="f_name">First Name</label>
                        <input type="text" id="f_name" name="f_name" class="border px-2 py-1 rounded"
                            value="{{$employee->f_name}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="l_name">Last Name</label>
                        <input type="text" id="l_name" name="l_name" class="border px-2 py-1 rounded"
                            value="{{$employee->l_name}}">
                    </div>
                </div>

                <!-- Row 2: Date of Birth + Address -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="border px-2 py-1 rounded"
                            value="{{$employee->dob}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" class="border px-2 py-1 rounded"
                            value="{{$employee->address}}">
                    </div>
                </div>

                <!-- Row 3: Primary + Secondary Contact -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="primary_contact">Primary Contact Number</label>
                        <input type="text" id="primary_contact" name="primary_contact" class="border px-2 py-1 rounded"
                            value="{{$employee->primary_contact}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="secondary_contact">Secondary Contact Number</label>
                        <input type="text" id="secondary_contact" name="secondary_contact"
                            class="border px-2 py-1 rounded" value="{{$employee->secondary_contact}}">
                    </div>
                </div>

                <!-- Row 4: NIC No + NIC Address -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="nic">National Identity Card No.</label>
                        <input type="text" id="nic" name="nic" class="border px-2 py-1 rounded"
                            value="{{$employee->nic}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="nic_address">NIC Address</label>
                        <input type="text" id="nic_address" name="nic_address" class="border px-2 py-1 rounded"
                            value="{{$employee->nic_address}}">
                    </div>
                </div>

                <!-- Row 5: Hire Date + Position -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="hire_date">Hire Date</label>
                        <input type="date" id="hire_date" name="hire_date" class="border px-2 py-1 rounded"
                            value="{{$employee->hire_date}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="position">Position</label>
                        <select id="position" name="position" class="border px-2 py-1 rounded w-full">
                            <option value="">-- Select Position --</option>
                            <option value="admin" {{ old('position', $employee->user->position ?? '') == 'admin' ?
                                'selected'
                                : ''
                                }}>Admin</option>
                            <option value="quality_supervisor" {{ old('position', $employee->user->position ?? '') ==
                                'quality_supervisor' ? 'selected' : '' }}>Quality Supervisor</option>
                            <option value="supervisor" {{ old('position', $employee->user->position ?? '') ==
                                'supervisor' ?
                                'selected' : '' }}>Supervisor</option>
                        </select>
                    </div>
                </div>

                <!-- Row 6: Email + Password -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="border px-2 py-1 rounded"
                            value="{{$employee->user->email}}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="border px-2 py-1 rounded"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Row 7: NIC Front + NIC Back Images -->
                <div class="flex w-full gap-10">
                    <!-- NIC Front Image -->
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="nic_front_image">NIC Front Image</label>
                        <div class="border px-2 py-1 rounded h-9 flex justify-between items-center">
                            <div class="text-sm">NIC Front</div>
                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="viewimage('{{ asset('storage/' . $employee->nic_front_image) }}')">
                                    <img src="{{ asset('icons/View.png') }}" alt="View">
                                </button>
                                <button type="button"
                                    onclick="viewdownload('{{ asset('storage/' . $employee->nic_front_image) }}')">
                                    <img src="{{ asset('icons/download_1.png') }}" alt="Download">
                                </button>
                                <button type="button" onclick="uploadNicFront()">
                                    <img src="{{ asset('icons/edit.png') }}" alt="Edit">
                                </button>
                            </div>
                        </div>
                        <input type="file" id="nic_front_image" name="nic_front_image" hidden>
                    </div>

                    <!-- NIC Back Image -->
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="nic_back_image">NIC Back Image</label>
                        <div class="border px-2 py-1 rounded h-9 flex justify-between items-center">
                            <div class="text-sm">NIC Back</div>
                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="viewimage('{{ asset('storage/' . $employee->nic_back_image) }}')">
                                    <img src="{{ asset('icons/View.png') }}" alt="View">
                                </button>
                                <button type="button"
                                    onclick="viewdownload('{{ asset('storage/' . $employee->nic_back_image) }}')">
                                    <img src="{{ asset('icons/download_1.png') }}" alt="Download">
                                </button>
                                <button type="button" onclick="uploadNicBack()">
                                    <img src="{{ asset('icons/edit.png') }}" alt="Edit">
                                </button>
                            </div>
                        </div>
                        <input type="file" id="nic_back_image" name="nic_back_image" hidden>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between px-6 mt-10">
            <div>
                <a href="{{ route('employee.delete', ['id'=>$employee->user->id]) }}"
                    class="bg-white rounded-md px-5 border border-orange-500 h-fit py-2 text-orange-500 flex justify-between gap-5 whitespace-nowrap">
                    <p>X</p>
                    <p>Delete Account</p>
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
        async function openChatModal() {
            const { value: text } = await Swal.fire({
                input: "textarea",
                inputLabel: "Message",
                inputPlaceholder: "Type your message here...",
                inputAttributes: {
                    "aria-label": "Type your message here"
                },
                showCancelButton: true
            });
            if (text) {
                Swal.fire({
                    title: "Your Message",
                    text: text,
                    icon: "success"
                });
            }
        }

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
    </script>
    <script>
        // Trigger file input when edit button is clicked
        function uploadNicFront() {
            document.getElementById('nic_front_image').click();
        }

        function uploadNicBack() {
            document.getElementById('nic_back_image').click();
        }

        // Optional: live preview for NIC Front
        const nicFrontInput = document.getElementById('nic_front_image');
        nicFrontInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Replace the NIC Front view image or show preview
                    console.log('NIC Front selected:', file.name);
                    // Example: update a preview img if you have one
                    // document.getElementById('nicFrontPreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Optional: live preview for NIC Back
        const nicBackInput = document.getElementById('nic_back_image');
        nicBackInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    console.log('NIC Back selected:', file.name);
                    // Example: update a preview img if you have one
                    // document.getElementById('nicBackPreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Functions to view or download NIC images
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
</div>

@endsection
