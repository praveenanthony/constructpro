@extends('layout.system-layout')

@section('system-layout')

<form action="{{ route('daily.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" value="{{$project->id}}" name="project_id" id="id">

    <div class="flex gap-8 justify-between">
        <div class="mr-10 flex gap-8">
            <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
                <a href="{{ route('supervisor.project.view', ['id'=>$project->id]) }}"
                    class="font-semibold text-sm w-fit h-fit">Back</a>
            </div>

            <div class="flex flex-col justify-center">
                <label for="" class="text-lg font-semibold">Project - <span
                        class="text-orange-500">{{$project->project_name}}</span></label>
            </div>

        </div>

        <div class="flex gap-8">
            <!-- Update -->
            <button type="submit"
                class="flex items-center bg-black rounded-md px-4 gap-2 border h-fit py-2 text-white justify-center">
                <img class="w-4 h-4" src="{{ asset('icons/upload_1.png') }}" alt="">
                <span>Update</span>
            </button>
        </div>
    </div>

    <div class="flex gap-5 mt-5">
        <div class="bg-[#7171710D] p-4 rounded-lg w-[60%] h-fit">
            <div class="flex justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Labor Payments</h2>
                <button type="button" onclick="laborOpenModel()" class="flex text-orange-500 gap-1 items-center"> <img
                        src="{{ asset('icons/edit_2.png') }}" alt="" class="w-4 h-4"> Edit</button>
            </div>
            <div class=" mt-2 overflow-x-auto">
                <table class="w-full border rounded-lg overflow-hidden">
                    <thead class="">
                        <tr>
                            <th class="text-sm px-4 text-left w-1/4">Labor</th>
                            <th class="text-sm px-4 text-center w-1/6">Rate (LKR)</th>
                            <th class="text-sm px-4 text-center w-1/6">No. of Workers</th>
                            <th class="text-sm px-4 text-right w-1/6">Amount (LKR)</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($workers as $worker)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- Labor Role -->
                            <td class="py-1 px-4 text-gray-800">{{ $worker->role }}</td>

                            <!-- Rate -->
                            <td class="py-1 px-4 text-center text-gray-600">
                                {{ number_format($worker->rate, 2) }}
                            </td>

                            <!-- No. of Workers -->
                            <td class="py-1 px-4 text-center">
                                <input type="number" min="0" value="0"
                                    class="border border-gray-300 rounded px-2 text-center w-20 focus:ring-1 focus:ring-orange-400"
                                    data-rate="{{ $worker->rate }}"
                                    oninput="calculateAmount(this, '{{ $worker->id }}')">
                            </td>

                            <!-- Amount -->
                            <td class="py-1 px-4 text-right">
                                <input type="text" name="amounts[{{ $worker->id }}]" value="0"
                                    class="border border-gray-300 rounded px-2 bg-gray-100 text-right w-24" readonly
                                    id="amount-{{ $worker->id }}">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No workers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
        <div class="w-[40%] flex flex-col gap-2">
            <div class="bg-[#7171710D] p-6 rounded-xl w-full shadow-sm h-fit">
                <h2 class="text-lg font-semibold text-gray-800 mb-1">Project Expenses</h2>

                <div class="space-y-2">
                    <!-- Equipment Total -->
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 font-medium">Equipment Total</span>
                        <span class="text-gray-800 font-semibold">LKR {{ number_format($equipmentTotal, 2) }}</span>
                    </div>

                    <!-- Labor Total -->
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 font-medium">Labor Total</span>
                        <span class="text-gray-800 font-semibold">LKR {{ number_format($laborsTotal, 2) }}</span>
                    </div>

                    <!-- Other Total -->
                    <div class="flex justify-between items-center border-b pb-2">
                        <span class="text-gray-600 font-medium">Other Total</span>
                        <span class="text-gray-800 font-semibold">LKR {{ number_format($otherTotal, 2) }}</span>
                    </div>

                    <!-- Grand Total -->
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-gray-900 font-bold">Grand Total</span>
                        <span class="text-orange-500 font-bold">
                            LKR {{ number_format($equipmentTotal + $laborsTotal + $otherTotal, 2) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="bg-[#7171710D] p-6 rounded-xl w-full shadow-sm h-fit flex justify-between mt-3">
                <label for="">Equipment</label>
                <input type="number" name="equipment"
                    class="border border-gray-300 rounded px-2 py-1 text-end focus:ring-1 focus:ring-orange-400">
            </div>
        </div>

    </div>

    <div class="bg-[#7171710D] p-6 rounded-xl mt-5">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Works</h2>
        <div class="grid grid-cols-3 gap-6">
            @forelse ($project->activities as $index => $activity)
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100">
                <!-- Activity Title -->
                <h2 class="text-base font-semibold text-gray-800 mb-3">{{ $index + 1 }}. {{ $activity->activity }}</h2>

                <!-- Progress Checkboxes -->
                <div class="flex gap-10 items-center">
                    @foreach ([20, 40, 60, 80, 100] as $milestone)
                    <div class="flex flex-col items-center text-xs text-gray-600">
                        <input type="checkbox" name="progress[{{ $activity->id }}][]"
                            class="progress-checkbox w-5 h-5 rounded-full accent-orange-500 cursor-pointer"
                            data-activity="{{ $index }}" data-milestone="{{ $milestone }}" @checked($activity->progress
                        >=
                        $milestone)
                        >
                        <span>{{ $milestone }}%</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <p class="text-gray-500 col-span-3 text-center">No activities found.</p>
            @endforelse
            <div>
                <button type="button" onclick="activityOpenModel()"
                    class="flex items-center gap-2 bg-white text-black font-semibold px-4 py-2 rounded-lg border transition">
                    <span class="font-bold">+</span>
                    <span>Add Work</span>
                </button>
            </div>
        </div>
    </div>

    <div class="bg-[#7171710D] p-6 rounded-xl mt-5 w-full">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Project Status</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Date Field -->
            <div class="flex flex-col">
                <label for="status_date" class="text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" id="status_date" name="status_date" value="{{ $date }}"
                    class="border border-gray-300 rounded-lg px-3 py-1">
            </div>

            <!-- File Upload Field -->
            <div class="flex flex-col">
                <label for="status_file" class="text-sm font-medium text-gray-700 mb-1">Upload Progress File</label>
                <input type="file" id="status_file" name="status_file"
                    class="border border-gray-300 rounded-lg px-3 py-1 bg-white">
            </div>
        </div>
    </div>

</form>

<div id="laborModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 relative overflow-y-auto max-h-[80vh]">
        <!-- Close Button -->
        <button type="button" onclick="laborCloseModal()"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-800 text-xl font-bold">
            ✕
        </button>

        <!-- Header -->
        <h2 class="text-2xl font-bold mb-6 text-center text-orange-500">Labor & Payment</h2>

        <!-- Form -->
        <form action="{{ route('workers.updateRates') }}" method="POST" class="space-y-4">
            @csrf

            @forelse ($workers as $worker)
            <div class="flex items-center justify-between gap-4">
                <span class="font-medium text-gray-700">{{ $worker->role }}</span>
                <input type="number" name="rates[{{ $worker->id }}]" value="{{ $worker->rate }}"
                    class="border border-gray-300 rounded-lg px-3 py-2 w-32 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition">
            </div>
            @empty
            <p class="text-gray-500 text-center">No workers found.</p>
            @endforelse

            <button type="submit"
                class="w-full bg-orange-500 text-white font-semibold py-2 rounded-lg hover:bg-orange-600 transition">
                Update Rates
            </button>
        </form>
    </div>
</div>

<div id="activityModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 relative overflow-y-auto max-h-[80vh]">
        <!-- Close Button -->
        <button type="button" onclick="activityCloseModal()"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-800 text-xl font-bold">
            ✕
        </button>

        <!-- Header -->
        <h2 class="text-2xl font-bold text-center text-orange-500">Add New Work</h2>
        <!-- Form -->
        <form action="{{ route('new.activity.store') }}" method="POST"
            class="space-y-4 bg-white p-6">
            @csrf

            <input type="hidden" name="project_id" id="id" value="{{$project->id}}">

            <!-- Activity Name -->
            <div class="flex flex-col">
                <label for="activity_name" class="text-sm font-medium text-gray-700 mb-1">Activity Name</label>
                <input type="text" id="activity_name" name="activity_name" placeholder="Enter activity name"
                    class="border border-gray-300 rounded-lg px-3 py-2"
                    required>
            </div>

            <!-- Price -->
            <div class="flex flex-col">
                <label for="activity_price" class="text-sm font-medium text-gray-700 mb-1">Estimate Price (LKR)</label>
                <input type="number" id="activity_price" name="activity_price" placeholder="Enter price" min="0"
                    class="border border-gray-300 rounded-lg px-3 py-2"
                    required>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full bg-orange-500 text-white font-semibold py-2 rounded-lg hover:bg-orange-600 transition">
                    Add Activity
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkboxes = document.querySelectorAll('.progress-checkbox');

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const activityId = this.dataset.activity;
                const milestone = parseInt(this.dataset.milestone);
                const related = document.querySelectorAll(`.progress-checkbox[data-activity="${activityId}"]`);

                related.forEach(cb => {
                    const cbMilestone = parseInt(cb.dataset.milestone);

                    // ✅ If checked, mark all lower or equal milestones
                    if (this.checked && cbMilestone <= milestone) {
                        cb.checked = true;
                    }

                    // ❌ If unchecked, unmark all higher milestones
                    if (!this.checked && cbMilestone >= milestone) {
                        cb.checked = false;
                    }
                });
            });
        });
    });
</script>

<script>
    function laborOpenModel() {
        document.getElementById('laborModal').classList.remove('hidden');
    }

    function laborCloseModal() {
        document.getElementById('laborModal').classList.add('hidden');
    }

    function activityOpenModel() {
        document.getElementById('activityModal').classList.remove('hidden');
    }

    function activityCloseModal() {
        document.getElementById('activityModal').classList.add('hidden');
    }
</script>

<script>
    function calculateAmount(input, workerId) {
        const rate = parseFloat(input.dataset.rate);
        const number = parseFloat(input.value) || 0;
        const amountField = document.getElementById(`amount-${workerId}`);
        amountField.value = (rate * number).toFixed(2);
    }
</script>
@endsection
