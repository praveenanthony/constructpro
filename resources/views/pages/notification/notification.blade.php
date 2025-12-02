@extends('layout.system-layout')

@section('system-layout')

<div class="w-full">
    <p class="text-lg font-semibold">Notifications</p>
    <p class="text-gray-500 text-sm">Manage your all notifications</p>
</div>

<div class="mt-10 flex flex-col gap-2">
    @forelse ($projectEstimate as $project)
    <div class="border-b border-gray-500 pb-2 flex justify-between items-start">
        <p class="text-gray-800">
            A new <span class="font-semibold">{{ strtolower($project->project_type) }}</span> project named <span
                class="font-semibold"> "{{
                $project->project_name }}"</span> has been
            assigned in <span class="font-semibold">{{ $project->project_location }}</span>.
        </p>
        <a href="{{ route('project.plan', ['id'=>$project->id]) }}" class="bg-orange-500 rounded-md px-4 gap-2 border h-fit py-2 text-white">Budget Plan</a>
    </div>
    @empty
    <p class="text-gray-500 text-center py-4">No project notifications found.</p>
    @endforelse
</div>

@endsection
