@extends('layout.system-layout')

@section('system-layout')
<div class="flex flex-col min-h-full">
    <div class="w-1/3">
        <p class="text-lg font-semibold">Support</p>
        <p class="text-gray-500 text-sm">Find the answers to all your questions</p>
    </div>

    <div class="flex-grow flex flex-col justify-center items-center text-center">
        <div>
            <img src="{{ asset('images/support.png') }}" alt="" class="items-center pl-12 pt-5">
            <p class="mb-2 font-extrabold">Experiencing an issue? Our team is ready to assist you.</p>
            <p class="font-semibold">Contact Technical Support:</p>
            <div class="flex justify-center">
                <p><span class="font-semibold">Phone: </span>+9471 2199892  |  +9475 0710137</p>
            </div>
            <div class="flex justify-center">
                <p><span class="font-semibold">Email: </span>support@abcsolutions.com</p>
            </div>
        </div>
    </div>
</div>
@endsection
