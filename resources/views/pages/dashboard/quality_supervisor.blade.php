@extends('layout.system-layout')

@section('system-layout')

<div class="flex w-full gap-8">
    <!-- Total Projects -->
    <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Projects</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($projectCount,2)}}</p>
    </div>

    <!-- Total Project Budget -->
    <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Project Budget</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($contract,2)}}</p>
    </div>

    <!-- Total Expenses -->
    <div class="p-4 w-1/4 bg-[#fef4ef] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Expenses</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($actual,2)}}</p>
    </div>

    <!-- Total Revenue -->
    <div class="p-4 w-1/4 bg-[#ededed] rounded-xl shadow hover:shadow-md transition cursor-pointer">
        <h3 class="text-sm font-semibold text-gray-700">Total Revenue</h3>
        <p class="text-3xl font-bold text-gray-500 mt-1">{{number_format($revenue,2)}}</p>
    </div>
</div>

@endsection
