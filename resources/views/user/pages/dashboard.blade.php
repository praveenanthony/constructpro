@extends('user.layout.layout')

@section('user-layout')
<div class="flex w-full gap-8">
        <!-- Total Projects -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Projects</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{$totalProject}}</p>
        </div>

        <!-- Total Contract Value -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Project Budget</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($totalContract, 2)}}</p>
        </div>

        <!-- Total Paid -->
        <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Paid</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($totalPaid, 2)}}</p>
        </div>

        <!-- Total Revenue -->
        <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
            <h3 class="text-sm font-semibold text-gray-700">Total Revenue</h3>
            <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($totalContract - $totalPaid, 2)}}</p>
        </div>
    </div>
@endsection
