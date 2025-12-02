@extends('auth.layout.auth-layout')

@section('auth-layout')

<div class="mt-16 w-[100%] bg-white ">
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">YOUR BASIC INFORMATIONS</h1>
    <p class="text-gray-500 mb-6 text-lg">Please complete your basic information.</p>

    <!-- Form -->
    <form action="{{ route('register.create') }}" method="POST" class="space-y-4">
        @csrf

        <div class="flex gap-5">
            <!-- First Name -->
            <div class="w-1/2">
                <label for="f_name" class="block text-sm font-medium text-gray-700">First Name</label>
                <input type="text" id="f_name" name="f_name" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>

            <!-- Last Name -->
            <div class="w-1/2">
                <label for="l_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                <input type="text" id="l_name" name="l_name" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" id="email" name="email" required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
        </div>

        <div class="flex gap-5">
            <!-- NIC -->
            <div class="w-1/2">
                <label for="nic_no" class="block text-sm font-medium text-gray-700">NIC Number</label>
                <input type="text" id="nic_no" name="nic_no"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>

            <!-- Date of Birth -->
            <div class="w-1/2">
                <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" id="dob" name="dob"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>
        </div>

        <div class="flex gap-5">
            <!-- Primary Contact -->
            <div class="w-1/2">
                <label for="primary_contact" class="block text-sm font-medium text-gray-700">Primary Contact</label>
                <input type="text" id="primary_contact" name="primary_contact"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>

            <!-- Secondary Contact -->
            <div class="w-1/2">
                <label for="secondary_contact" class="block text-sm font-medium text-gray-700">Secondary Contact</label>
                <input type="text" id="secondary_contact" name="secondary_contact"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm">
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-start mt-12">
            <button type="submit"
                class="text-white bg-orange-500 hover:bg-orange-600 rounded-3xl px-8 py-2 font-semibold shadow-md">
                Register
            </button>
        </div>
    </form>

</div>

@endsection
