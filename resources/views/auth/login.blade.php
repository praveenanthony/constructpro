@extends('auth.layout.auth-layout')

@section('auth-layout')

<div class="mt-16 w-[70%] bg-white ">
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">WELCOME TO CONSTRUCTPRO!</h1>
    <p class="text-gray-500 mb-6 text-lg">Sign in and start building your dream house</p>

    <!-- Form -->
    <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
            <input type="email" id="email" name="email"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"
                required>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"
                required>
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center space-x-2">
                <input type="checkbox" name="remember"
                    class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                <span class="text-gray-600">Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-orange-500 hover:underline">Forgot Password?</a>
        </div>

        <!-- Button -->
        <button type="submit"
            class="text-white bg-orange-500 hover:bg-orange-600 rounded-3xl px-8 py-1 font-semibold shadow-md">
            Sign in
        </button>
    </form>
    {{-- <div class="flex items-center gap-2 mt-10">
        <p>Or sign in using:</p>
        <hr class="flex-grow border-gray-300">
    </div>
    <div class="flex items-center gap-10 mt-10 px-3">
        <a class="gap-2 px-3 py-1 shadow-lg rounded-lg flex border border-transparent hover:border-gray-100"
            href=""><img src="{{ asset('icons/fb.png') }}" alt="">Facebook</a>
        <a class="gap-2 px-3 py-1 shadow-lg rounded-lg flex border border-transparent hover:border-gray-100"
            href=""><img src="{{ asset('icons/Google.png') }}" alt="">Google</a>
    </div> --}}

</div>

@endsection
