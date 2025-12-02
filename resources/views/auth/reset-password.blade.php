@extends('auth.layout.auth-layout')

@section('auth-layout')

<div class="mt-16 w-[70%] bg-white ">
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">RESET YOUR PASSWORD</h1>
    <p class="text-gray-500 mb-6 text-lg whitespace-nowrap">Secure your account by resetting your password using the
        link provided.</p>

    <!-- Form -->
    <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
        @csrf
        <!-- If using Laravel's password reset -->
        {{-- <input type="hidden" name="token" value="{{ $token }}">--}}
        <input type="hidden" name="email" value="{{$email}}">

        <!-- New Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
            <input type="password" id="password" name="password"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"
                required>
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-orange-500 focus:border-orange-500 sm:text-sm"
                required>
        </div>

        <!-- Button -->
        <button type="submit"
            class="text-white bg-orange-500 hover:bg-orange-600 rounded-3xl px-8 py-2 font-semibold shadow-md">
            Confirm
        </button>
    </form>
</div>

@endsection
