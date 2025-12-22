@extends('layout.system-layout')

@section('system-layout')

<div class="w-full">
    <p class="text-lg font-semibold">Project - <span class="text-orange-500">{{$project->project_name}}</span></p>
</div>

<div class="flex flex-col">
    <div class="flex gap-5 mt-5">
        <div class="w-1/2 bg-slate-200 p-4 rounded-lg h-fit">
            <p class="font-semibold mb-4 text-lg">Project Details</p>
            <div class="grid grid-cols-3 gap-4">
                <div class="flex flex-col">
                    <span class="font-semibold">Project ID:</span>
                    <span>{{ $project->project_id }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Client Name:</span>
                    <span>{{ $project->client->f_name }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Project Type:</span>
                    <span>{{ $project->project_type }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Project Size:</span>
                    <span>{{ $project->project_size }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Project Location:</span>
                    <span>{{ $project->project_location }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-semibold">Contract Value:</span>
                    <span>{{ $project->contract_value }}</span>
                </div>
            </div>
        </div>

        <div class="flex w-1/2 gap-5">

            <!-- Project Dates & Work -->
            <div class="w-1/2 bg-slate-200 p-4 rounded-lg h-fit">
                <div class="flex justify-between border-b ">
                    <div class="flex flex-col gap-2">
                        <div class="flex flex-col">
                            <span class="font-medium">Start Date:</span>
                            <span>{{ \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-medium">Finish Date:</span>
                            <span>{{ \Carbon\Carbon::parse($project->finish_date)->format('d-m-Y') }}</span>
                        </div>
                    </div>
                    <div class="flex flex-col items-end justify-center">
                        <span class="font-medium">Remaining Days</span>
                        @php
                        $remainingDays = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($project->finish_date),
                        false);
                        @endphp
                        <p>
                            <span class="text-2xl text-orange-500">{{ $remainingDays > 0 ? $remainingDays : 0 }}</span>
                            <span>Day(s)</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Team Members -->
            <div class="w-1/2 bg-gray-800 text-white p-4 rounded-lg h-fit">
                <p class="font-semibold mb-4 text-lg">Team Members</p>
                <div class="flex flex-col gap-3">
                    @foreach ($project->members as $member )
                    <div class="flex gap-2 items-center">
                        <div class="border rounded-full h-fit">
                            @if($member->profile_img)
                            <img src="{{ asset('storage/' . $member->profile_img) }}" alt="Profile"
                                class="w-10 h-10 rounded-full object-cover">
                            @else
                            <img src="{{ asset('images/upload.png') }}" alt="Profile"
                                class="w-10 h-10 rounded-full object-cover">
                            @endif
                        </div>
                        <div>
                            <p class="text-lg">{{$member->f_name . ' ' . $member->l_name}}</p>
                            <p class="">{{ucwords(str_replace('_', ' ', $member->user->position))}}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    <div class="mt-5">
        <!-- Header -->
        <p class="w-full p-3 bg-[#fcf4ef] font-semibold text-lg rounded-md border border-[#f3e3d6]">
            Budget Plan
        </p>

        <div class="flex flex-col md:flex-row gap-10 p-2 mt-2 bg-white rounded-b-md">

            <!-- Project Activities -->
            <div class="w-full md:w-1/2">
                <p class="font-semibold mb-3 text-gray-800 border-b border-gray-300 pb-1">
                    Project Activities
                </p>

                @forelse ($project->activities as $index => $activity)
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <span class="text-gray-500 w-6 text-right">{{ $index + 1 }}.</span>
                        <p class="text-gray-800">{{ $activity->activity }}</p>
                    </div>

                    @if(isset($activity->price))
                    <span class="text-sm text-gray-600">Rs. {{ number_format($activity->price, 2) }}</span>
                    @endif
                </div>
                @empty
                <p class="text-gray-500 italic mt-2">No activities found.</p>
                @endforelse
            </div>

            <!-- Upload Estimated Section -->
            <div class="w-full md:w-1/2">
                <p class="font-semibold mb-3 text-gray-800 border-b border-gray-300 pb-1">
                    Upload Estimate
                </p>

                <form action="{{ route('projects.upload_estimate') }}" method="POST"
                    enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4 mt-3">
                    @csrf

                    <input type="hidden" name="id" value="{{$project->id}}">

                    <div class="flex-1">
                        <input type="file" id="estimate_file" name="estimate_file"
                            class="w-full border border-gray-300 px-3 py-2 rounded-md focus:ring-2 focus:ring-orange-400 focus:outline-none"
                            required>
                    </div>

                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 transition-colors rounded-md px-8 py-2 text-white font-medium shadow-sm">
                        Save
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


@endsection
