@extends('layout.system-layout')

@section('system-layout')

<div>

    <div class="mr-10 flex gap-8">
        <div class="pb-2 border-b border-gray-300">
            <a href="{{ route('projects') }}" class="pr-16 pl-2 font-semibold text-sm">Back</a>
        </div>
        <div class="pb-2">
            <h3 class="text-lg text-orange-500 font-semibold">
                Create a New Project
            </h3>
        </div>
    </div>
    <form action="{{ route('project.store') }}" method="POST" enctype="multipart/form-data" class="mt-10">
        @csrf
        <div class="flex">
            <div class="w-2/3 space-y-6 pr-5 border-r">

                <!-- Project Name & Client Name -->
                <div class="flex w-full gap-10">

                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="project_name" class="font-medium text-gray-700">Project Name</label>
                        <input type="text" id="project_name" name="project_name" class="border px-2 py-1 rounded" required>
                    </div>

                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="client_name" class="font-medium text-gray-700">Client Name</label>
                        <select id="client_name" name="client_name"
                            class="border px-2 py-1 rounded w-full focus:outline-none focus:ring-2 focus:ring-orange-400 transition" required>
                            <option value="" disabled selected>Select a client</option>
                            @forelse ($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->f_name . ' ' . $client->l_name }}</option>
                            @empty
                            <option disabled>No clients found</option>
                            @endforelse
                        </select>
                    </div>

                </div>

                <!-- Project Type & Location -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="project_type" class="font-medium text-gray-700">Project Type</label>
                        <select id="project_type" name="project_type"
                            class="border border-gray-300 px-2 py-1 rounded focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            <option value="">Select Project Type</option>
                            <option value="residential">Residential Building</option>
                            <option value="commercial">Commercial Building</option>
                            <option value="road">Road Construction</option>
                            <option value="bridge">Bridge Construction</option>
                            <option value="renovation">Renovation / Remodeling</option>
                            <option value="infrastructure">Infrastructure Development</option>
                            <option value="industrial">Industrial Project</option>
                            <option value="landscaping">Landscaping Project</option>
                        </select>
                    </div>

                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="project_location" class="font-medium text-gray-700">Project Location</label>
                        <input type="text" id="project_location" name="project_location"
                            class="border px-2 py-1 rounded" required>
                    </div>
                </div>

                <!-- Size & Start Date -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="start_date" class="font-medium text-gray-700">Project Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="border px-2 py-1 rounded" required>
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="finish_date" class="font-medium text-gray-700">Project Finish Date</label>
                        <input type="date" id="finish_date" name="finish_date" class="border px-2 py-1 rounded" required>
                    </div>
                </div>

                <script>
                    const startDate = document.getElementById('start_date');
                    const finishDate = document.getElementById('finish_date');

                    // Get today's date (YYYY-MM-DD)
                    const today = new Date().toISOString().split("T")[0];

                    // 🔒 Disable past dates for start date
                    startDate.min = today;

                    // When start date changes → update finish date min
                    startDate.addEventListener('change', function () {
                        finishDate.min = this.value; // Finish date cannot be before start date
                        if (finishDate.value < this.value) {
                            finishDate.value = ""; // Reset invalid value
                        }
                    });

                    // Optional: Validate on form submit
                    document.querySelector("form").addEventListener("submit", function (event) {
                        if (finishDate.value < startDate.value) {
                            event.preventDefault();
                            alert("Finish date must be after Start date.");
                        }
                    });
                </script>

                <!-- Finish Date & Contract Value -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="project_size" class="font-medium text-gray-700">Project Size (sq.ft)</label>
                        <input type="number" id="project_size" name="project_size" class="border px-2 py-1 rounded" required>
                    </div>
                    <div class="flex flex-col w-1/2 gap-2">
                        <label for="contract_value" class="font-medium text-gray-700">Contract Value</label>
                        <input type="number" id="contract_value" name="contract_value" class="border px-2 py-1 rounded" required>
                    </div>
                </div>

                <!-- Documents -->
                <div class="flex w-full gap-10">
                    <div class="flex flex-col w-full gap-2">
                        <label for="documents" class="font-medium text-gray-700">Documents</label>

                        <!-- Upload Box -->
                        <div id="dropZone"
                            class="flex flex-col justify-center items-center p-8 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer transition relative overflow-hidden">

                            <!-- Default Upload UI -->
                            <div id="uploadDefault"
                                class="flex flex-col justify-center items-center text-center space-y-2">
                                <img src="{{ asset('icons/upload.png') }}" alt="Upload Icon" class="w-16 opacity-70">
                                <p class="text-gray-600 text-sm">Upload files (Max 10 MB each)</p>
                                <p class="text-gray-600 text-sm">
                                    Drag & drop files or
                                    <span id="browseText"
                                        class="text-orange-500 font-semibold cursor-pointer">browse</span>
                                </p>
                            </div>

                            <!-- Preview Section -->
                            <div id="previewContainer" class="hidden w-full flex flex-wrap justify-center items-center">
                            </div>
                        </div>

                        <!-- Hidden File Input -->
                        <input type="file" id="documents" name="documents[]" multiple
                            accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xlsx,.txt" class="hidden">
                    </div>
                </div>

                <!-- Add Team Members -->
                <div class="w-full border rounded-lg p-4 bg-white shadow-sm">
                    <!-- Header -->
                    <div class="w-full bg-orange-100 text-orange-800 px-3 py-2 font-semibold rounded-t-md">
                        + Add Team Members
                    </div>

                    <!-- Input Row -->
                    <div class="flex flex-wrap items-end gap-5 mt-4">
                        <!-- Team Member -->
                        <div class="flex flex-col w-2/3 gap-2">
                            <label for="member" class="font-medium text-gray-700">Team Member</label>
                            <select id="member" name="member"
                                class="border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400 transition duration-200 ease-in-out">
                                <option value="">Select a member</option>
                                @forelse ($members as $member)
                                <option value="{{ $member->employee->id }}">
                                    {{ $member->employee->emp_id }} — {{ $member->employee->l_name }} — {{ ucfirst(str_replace('_', ' ', $member->position)) }}
                                </option>
                                @empty
                                <option disabled>No team members found</option>
                                @endforelse
                            </select>
                        </div>

                        <!-- Add Button -->
                        <div class="flex justify-end">
                            <button type="button"
                                class="bg-orange-500 text-white px-5 py-2.5 rounded-md hover:bg-orange-600 active:scale-95 transition duration-200 shadow-sm"
                                onclick="addTeamMember()">
                                Add
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Team Member List -->
                    <div id="teamList" class="mt-4 space-y-3"></div>
                </div>

                <!--  Key Activities -->
                <div class="w-full border rounded-lg p-4 bg-white shadow-sm">
                    <!-- Header -->
                    <div class="w-full bg-orange-100 text-orange-800 px-3 py-2 font-semibold rounded-t-md">
                        + Key Activities
                    </div>

                    <!-- Input Row -->
                    <div class="flex flex-wrap items-end gap-5 mt-4">
                        <!-- Key Activity -->
                        <div class="flex flex-col w-2/3 gap-2">
                            <label for="activity" class="font-medium text-gray-700">Key Activity</label>
                            <input type="text" id="activity" name="activity"
                                class="border border-gray-300 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400 transition duration-200 ease-in-out"
                                placeholder="Enter key activity">
                        </div>

                        <!-- Add Button -->
                        <div class="flex justify-end">
                            <button type="button"
                                class="bg-orange-500 text-white px-5 py-2.5 rounded-md hover:bg-orange-600 active:scale-95 transition duration-200 shadow-sm"
                                onclick="addKeyActivity()">
                                Add
                            </button>
                        </div>
                    </div>

                    <!-- Dynamic Activity List -->
                    <div id="activityList" class="mt-4 space-y-3"></div>
                </div>

            </div>
            <div class="w-1/3 px-2">
                <div class="border rounded-lg px-2 pb-2 bg-white shadow-sm">
                    <div class="p-4 flex justify-center">
                        <img src="" alt="" class="w-40 h-40 rounded-full border"
                            id="profile-img">
                    </div>
                    <div class="mt-2 grid grid-cols-2 text-sm gap-y-1">
                        <p class="font-medium">Client Name:</p>
                        <p id="c-name"></p>
                        <p class="font-medium">Date of Birth:</p>
                        <p id="c-dob"></p>
                        <p class="font-medium">NIC:</p>
                        <p id="c-nic"></p>
                        <p class="font-medium">Address:</p>
                        <p id="c-address"></p>
                        <p class="font-medium">Phone Number:</p>
                        <p id="c-phone"></p>
                        <p class="font-medium">Email:</p>
                        <p id="c-email"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-10">
            <button type="reset" class="bg-transparent rounded-md px-10 border border-black h-fit py-2 text-black mt-8">
                Reset
            </button>
            <button type="submit"
                class="bg-orange-500 rounded-md px-10 border border-orange-500 h-fit py-2 text-white mt-8">
                Save
            </button>
        </div>
    </form>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('documents');
        const previewContainer = document.getElementById('previewContainer');
        const browseText = document.getElementById('browseText');
        const uploadDefault = document.getElementById('uploadDefault');
        // Click handlers
        dropZone.addEventListener('click', () => fileInput.click());
        browseText.addEventListener('click', (e) => { e.stopPropagation(); fileInput.click(); });
        // Drag highlight
        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-orange-400', 'bg-orange-50'); });
        dropZone.addEventListener('dragleave', () => { dropZone.classList.remove('border-orange-400', 'bg-orange-50'); });
        // Drop files
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-orange-400', 'bg-orange-50');
            handleFiles(e.dataTransfer.files);
        });
        // File input change
        fileInput.addEventListener('change', () => handleFiles(fileInput.files));
        function handleFiles(files) {
            if (!files.length) return;
            previewContainer.innerHTML = "";
            previewContainer.classList.remove('hidden');
            uploadDefault.classList.add('hidden');
            Array.from(files).forEach(file => {
                if (file.size > 10 * 1024 * 1024) { // 10 MB limit
                    alert(`"${file.name}" exceeds the 10MB size limit.`);
                    return;
                }
                const wrapper = document.createElement('div');
                wrapper.className = "relative group w-32";
                // IMAGE PREVIEW
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = "w-full h-32 object-cover rounded-lg shadow";
                        wrapper.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    // FILE ICON + NAME for non-images
                    const fileIcon = document.createElement('div');
                    fileIcon.className = "w-full h-32 flex flex-col justify-center items-center border rounded-lg bg-gray-100 text-sm p-2 text-center overflow-hidden";
                    fileIcon.innerHTML = `<p class="font-semibold text-gray-700 truncate">${file.name}</p>`;
                    wrapper.appendChild(fileIcon);
                }
                // Remove button
                const removeBtn = document.createElement('button');
                removeBtn.textContent = "✕";
                removeBtn.className = "absolute top-1 right-1 bg-black bg-opacity-50 text-white rounded-full text-xs px-1 hidden group-hover:block";
                removeBtn.onclick = () => {
                    wrapper.remove();
                    if (previewContainer.children.length === 0) {
                        uploadDefault.classList.remove('hidden');
                        previewContainer.classList.add('hidden');
                    }
                };
                wrapper.appendChild(removeBtn);
                previewContainer.appendChild(wrapper);
            });
        }
    </script>

    <script>
        function addTeamMember() {
            const memberSelect = document.getElementById('member');
            const memberId = memberSelect.value;
            const memberText = memberSelect.options[memberSelect.selectedIndex].text;

            if (!memberId) {
                memberSelect.classList.add('ring-2', 'ring-red-400');
                setTimeout(() => memberSelect.classList.remove('ring-2', 'ring-red-400'), 800);
                return;
            }

            const teamList = document.getElementById('teamList');

            // Check for duplicates
            const existingMembers = Array.from(teamList.querySelectorAll('input[name="members[]"]'))
                .map(input => input.value);

            if (existingMembers.includes(memberId)) {
                alert('This member has already been added.');
                return;
            }

            // Create new member field
            const newField = document.createElement('div');
            newField.className = 'flex items-center gap-3 bg-orange-50 border border-orange-200 p-3 rounded-md shadow-sm transition-all duration-300 ease-in-out opacity-0 translate-y-2';

            newField.innerHTML = `
                <input
                    type="hidden"
                    name="members[]"
                    value="${memberId}"
                >
                <span class="flex-1 text-gray-800 font-medium">${memberText}</span>
                <button
                    type="button"
                    class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 active:scale-95 transition duration-200"
                    onclick="removeTeamMember(this)"
                >
                    Remove
                </button>
            `;

            teamList.appendChild(newField);

            // Animate entry
            requestAnimationFrame(() => {
                newField.classList.remove('opacity-0', 'translate-y-2');
            });

            // Reset select
            memberSelect.value = '';
        }

        function removeTeamMember(button) {
            const field = button.parentElement;
            field.classList.add('opacity-0', 'translate-x-2', 'transition', 'duration-200');
            setTimeout(() => field.remove(), 200);
        }
    </script>

    <script>
        function addKeyActivity() {
            const activityInput = document.getElementById('activity');
            const activityName = activityInput.value.trim();

            if (!activityName) {
                activityInput.classList.add('ring-2', 'ring-red-400');
                setTimeout(() => activityInput.classList.remove('ring-2', 'ring-red-400'), 800);
                return;
            }

            const activityList = document.getElementById('activityList');

            // Prevent duplicate activities
            const existingActivities = Array.from(activityList.querySelectorAll('input[name="activities[]"]'))
                .map(input => input.value.toLowerCase());

            if (existingActivities.includes(activityName.toLowerCase())) {
                alert('This activity has already been added.');
                return;
            }

            // Create new activity field
            const newField = document.createElement('div');
            newField.className = 'flex items-center gap-3 bg-orange-50 border border-orange-200 p-3 rounded-md shadow-sm transition-all duration-300 ease-in-out opacity-0 translate-y-2';

            newField.innerHTML = `
                <input
                    type="hidden"
                    name="activities[]"
                    value="${activityName}"
                >
                <span class="flex-1 text-gray-800 font-medium">${activityName}</span>
                <button
                    type="button"
                    class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 active:scale-95 transition duration-200"
                    onclick="removeKeyActivity(this)"
                >
                    Remove
                </button>
            `;

            activityList.appendChild(newField);

            // Animate entry
            requestAnimationFrame(() => {
                newField.classList.remove('opacity-0', 'translate-y-2');
            });

            // Clear input
            activityInput.value = '';
        }

        function removeKeyActivity(button) {
            const field = button.parentElement;
            field.classList.add('opacity-0', 'translate-x-2', 'transition', 'duration-200');
            setTimeout(() => field.remove(), 200);
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#client_name').on('change', function() {
                var clientId = $(this).val();
                if (!clientId) return;

                $.ajax({
                    url: '/clients/' + clientId, // Laravel route to fetch client
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        // Update client details
                        $('#c-name').text(data.f_name + ' ' + data.l_name);
                        $('#c-dob').text(data.dob || '-');
                        $('#c-nic').text(data.nic_no || '-');
                        $('#c-address').text(data.address || '-');
                        $('#c-phone').text(data.primary_contact || '-');
                        $('#c-email').text(data.user.email || '-');

                        // Update profile image
                        $('#profile-img').attr('src', data.profile_img ? '/storage/' + data.profile_img : '{{ asset("images/default.png") }}');
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('An error occurred while fetching client data.');
                    }
                });
            });
        });
    </script>

</div>

@endsection
