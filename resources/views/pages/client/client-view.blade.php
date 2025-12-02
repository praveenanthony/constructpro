@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('clients') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
    </div>
    <form action="{{ route('client.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{$client->id}}">
        <div class="flex">
            <div class="w-[20%] flex flex-col items-center mt-10 border-r">
                <!-- Preview image -->
                <button type="button" onclick="document.getElementById('imageInput').click();" class="flex gap-2 h-fit">
                    <img id="previewImage"
                        src="{{ $client->profile_img ? asset('storage/' . $client->profile_img) : asset('images/upload.png') }}"
                        alt="{{$client->profile_img}}" class="rounded-full w-40 h-40">
                </button>
                <input type="file" id="imageInput" name="profile_img" hidden accept="image/*">

                <div class="justify-items-center">
                    <p class="mt-10 font-semibold">{{$client->f_name . ' ' . $client->l_name}}</p>

                    <button class="mt-10 py-2 rounded flex items-center justify-center gap-2 text-sm wh" type="button"
                        onclick="openChatModal()">
                        <img class="h-5" src="{{ asset('icons/chat_1.png') }}" alt="">
                        Chat with client
                    </button>
                </div>
            </div>

            <div class="w-[80%] px-10 space-y-6">
                <!-- Row 1: First + Last Name -->
                <div class="w-full bg-pink-200 px-2 py-1 font-semibold">General Information</div>
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="nic_no">National Identity Card No.</label>
                        <input type="text" id="nic_no" name="nic_no" class="border px-2 py-1 rounded"
                            value="{{ old('nic_no', $client->nic_no) }}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="f_name">First Name</label>
                        <input type="text" id="f_name" name="f_name" class="border px-2 py-1 rounded"
                            value="{{ old('f_name', $client->f_name) }}">

                    </div>
                </div>

                <!-- Row 2: Date of Birth + Address -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="l_name">Last Name</label>
                        <input type="text" id="l_name" name="l_name" class="border px-2 py-1 rounded"
                            value="{{ old('l_name', $client->l_name) }}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="border px-2 py-1 rounded"
                            value="{{ old('dob', $client->dob) }}">
                    </div>
                </div>

                <!-- Row 3: Primary + Secondary Contact -->
                <div class="flex w-full gap-10 items-center">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" class="border px-2 py-1 rounded"
                            value="{{ old('address', $client->address) }}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="gender">Gender</label>
                        <div class="flex gap-10">
                            <div class="flex gap-2">
                                <input type="radio" id="gender_male" name="gender" value="male" {{ old('gender',
                                    $client->gender) == 'male' ? 'checked' : '' }}>
                                <label for="gender_male">Male</label>
                            </div>
                            <div class="flex gap-2">
                                <input type="radio" id="gender_female" name="gender" value="female" {{ old('gender',
                                    $client->gender) == 'female' ? 'checked' : '' }}>
                                <label for="gender_female">Female</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 4: NIC No + NIC Address -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="primary_contact">Primary Contact Number</label>
                        <input type="text" id="primary_contact" name="primary_contact" class="border px-2 py-1 rounded"
                            value="{{ old('primary_contact', $client->primary_contact) }}">
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="secondary_contact">Secondary Contact Number</label>
                        <input type="text" id="secondary_contact" name="secondary_contact"
                            class="border px-2 py-1 rounded"
                            value="{{ old('secondary_contact', $client->secondary_contact) }}">
                    </div>
                </div>

                <!-- Row 5: Email -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="border px-2 py-1 rounded"
                            value="{{ old('email', $client->user->email) }}">
                    </div>
                </div>

                <!-- Row 6: Email + Password -->
                <div class="w-full bg-pink-200 px-2 py-1 font-semibold">Documents & Attachments</div>
                <!-- Row 7: NIC Front + NIC Back Images -->
                <div class="grid grid-cols-2 gap-10 w-full">
                    @php
                    $files = [
                    'nic_img' => 'NIC Card',
                    'bank_img' => 'Bank Book',
                    ];
                    @endphp

                    @foreach($files as $field => $label)
                    <div class="flex flex-col gap-2">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <div class="border px-2 py-1 rounded h-9 flex justify-between items-center">
                            <div class="text-sm">{{ $label }}</div>
                            <div class="flex gap-2">
                                @if($client->$field)
                                <button type="button" onclick="viewFile('{{ asset('storage/' . $client->$field) }}')">
                                    <img src="{{ asset('icons/View.png') }}" alt="View">
                                </button>
                                <button type="button"
                                    onclick="downloadFile('{{ asset('storage/' . $client->$field) }}')">
                                    <img src="{{ asset('icons/download_1.png') }}" alt="Download">
                                </button>
                                @endif
                                <button type="button" onclick="triggerUpload('{{ $field }}')">
                                    <img src="{{ asset('icons/edit.png') }}" alt="Edit">
                                </button>
                            </div>
                        </div>
                        <input type="file" id="{{ $field }}" name="{{ $field }}" hidden>
                    </div>
                    @endforeach
                </div>

                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-full gap-2">
                        <label for="note">Notes</label>
                        <textarea class="border px-2 py-1 rounded" name="note" cols="30"
                            rows="5">{{ old('note', $client->note) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-between px-6 mt-10">
            <div>
                <a href="{{ route('client.delete', ['id'=>$client->user->id]) }}"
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
        // Trigger file input for editing
        function triggerUpload(fieldId) {
            document.getElementById(fieldId).click();
        }

        // Preview selected file (optional)
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    console.log(event.target.name + ' selected:', file.name);
                }
            });
        });

        // Open file in new tab
        function viewFile(url) {
            window.open(url, '_blank');
        }

        // Download file
        function downloadFile(url) {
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
