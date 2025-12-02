@extends('layout.system-layout')

@section('system-layout')
<div class="flex justify-between min-h-full">
    <div>
        <div class="mr-10 flex gap-8">
            <div class="pb-2 border-b border-gray-300 pr-16 pl-2 flex items-center">
                <a href="{{ route('project.view', ['id'=>$project->id]) }}"
                    class="font-semibold text-sm w-fit h-fit">Back</a>
            </div>

            <div class="flex flex-col">
                <label class="text-lg text-orange-500 font-semibold">
                    Invoice
                </label>
            </div>
        </div>
    </div>
    <div>
        <div class="flex gap-8 font-semibold">
            <div>
                <p class="">Contract Price</p>
                <p class="">Paid Price</p>
                <p class="">Revenue Price</p>
            </div>
            <div class="text-end">
                <p>{{number_format($project->contract_value,2)}}</p>
                <p>{{number_format($project->paid,2)}}</p>
                <p>{{number_format($project->contract_value - $project->paid,2)}}</p>
            </div>
        </div>
    </div>

</div>

<form action="{{ route('invoices.store') }}" method="POST">
    @csrf
    <div class="mt-5">
        <div class="flex justify-between mt-5 text-lg">
            <div class="flex gap-5">
                <div class="flex flex-col gap-2">
                    <label for="">Client Name</label>
                    <label for="">Client Address</label>
                    <label for="">Contact Number</label>
                </div>
                <div class="flex flex-col gap-2 font-semibold">
                    <label for="">{{$project->client->f_name . ' ' . $project->client->l_name}}</label>
                    <label for="">{{$project->client->address}}</label>
                    <label for="">{{$project->client->primary_contact}}</label>
                </div>
            </div>
            <div class="flex gap-5">
                <div class="flex flex-col gap-2">
                    <label for="">Project ID</label>
                    <label for="">Project Name</label>
                    <label for="">Project Location</label>
                </div>
                <div class="flex flex-col gap-2 font-semibold">
                    <label for="">{{$project->project_id}}</label>
                    <label for="">{{$project->project_name}}</label>
                    <label for="">{{$project->project_location}}</label>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <p class="font-semibold mb-3">Description:</p>

            <table class="w-full border-collapse border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-3 py-2 text-left">Description</th>
                        <th class="border border-gray-300 px-3 py-2 text-right">Estimated Price</th>
                        <th class="border border-gray-300 px-3 py-2 text-right">Paid Price</th>
                        <th class="border border-gray-300 px-3 py-2 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($project->activities as $activity)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-3 py-2">{{ $activity->activity }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            {{ number_format($activity->price, 2) }}
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            {{ number_format($activity->invoiceItems->sum('amount'), 2) }}

                        </td>

                        <td class="border border-gray-300 px-3 py-2 text-right">
                            <input type="number" name="amounts[{{ $activity->id }}]" step="0.01"
                                class="w-full border border-gray-300 rounded px-2 py-1 text-right">
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-gray-500 py-3">
                            No activities found.
                        </td>
                    </tr>
                    @endforelse

                    <!-- Subtotal -->
                    <tr class="font-semibold">
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2 text-right">Subtotal</td>
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            <input type="number" name="subtotal" step="0.01"
                                class="w-full border border-gray-300 rounded px-2 py-1 text-right">
                            {{-- get amounts total --}}
                        </td>
                    </tr>

                    <!-- Discount -->
                    <tr class="font-semibold">
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2 text-right">Discount</td>
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            <input type="number" name="discount" step="0.01"
                                class="w-full border border-gray-300 rounded px-2 py-1 text-right">
                        </td>
                    </tr>

                    <!-- Total -->
                    <tr class="font-bold">
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2"></td>
                        <td class="px-3 py-2 text-right text-orange-600">Total</td>
                        <td class="border border-gray-300 px-3 py-2 text-right">
                            <input type="number" name="total" step="0.01" class="w-full border border-gray-300 rounded px-2 py-1 text-right
                                font-semibold text-orange-600">
                            {{-- get amounts total - Discount --}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <div class="mt-5 flex justify-end items-end">
        <input type="hidden" name="id" id="id" value="{{$project->id}}">
        <button type="submit" class="flex items-center gap-2 bg-orange-500
               text-white font-medium rounded-md px-4 py-2 shadow-md hover:shadow-lg">
            <img class="w-5 h-5" src="{{ asset('icons/print.png') }}" alt="Print Icon">
            Print
        </button>
    </div>
</form>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const amountInputs = document.querySelectorAll('input[name^="amounts"]');
        const subtotalInput = document.querySelector('input[name="subtotal"]');
        const discountInput = document.querySelector('input[name="discount"]');
        const totalInput = document.querySelector('input[name="total"]');

        function calculateTotals() {
            // ✅ Calculate subtotal
            let subtotal = 0;
            amountInputs.forEach(input => {
                const value = parseFloat(input.value) || 0;
                subtotal += value;
            });
            subtotalInput.value = subtotal.toFixed(2);

            // ✅ Get discount and calculate total
            const discount = parseFloat(discountInput.value) || 0;
            const total = subtotal - discount;
            totalInput.value = total.toFixed(2);
        }

        // 🔁 Recalculate whenever values change
        amountInputs.forEach(input => {
            input.addEventListener("input", calculateTotals);
        });

        discountInput.addEventListener("input", calculateTotals);
    });
</script>

@endsection
