@extends('auth.layout.auth-layout')

@section('auth-layout')

<div class="mt-16 w-[70%] bg-white ">
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">FORGOT PASSWORD?</h1>
    <p class="text-gray-500 mb-6 text-lg whitespace-nowrap">Don’t worry! Enter your registered email address to get
        password reset instructions.</p>

    <!-- Form -->
    <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
            <input type="email" id="email" name="email"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"
                required>
        </div>

        <!-- Button -->
        <button type="submit"
            class="text-white bg-orange-500 hover:bg-orange-600 rounded-3xl px-8 py-1 font-semibold shadow-md">
            Send
        </button>
    </form>
    <div class="flex flex-col gap-2 mt-10">
        <a href="#">Remember your password?</a>
        <a class="flex items-center gap-2" href="{{ route('login') }}"><img class="h-3"
                src="{{ asset('icons/arrow.png') }}" alt=""> Sign in</a>
    </div>


</div>

@endsection
