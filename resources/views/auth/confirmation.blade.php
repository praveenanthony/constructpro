@extends('auth.layout.auth-layout')

@section('auth-layout')

<div class="mt-16 w-[70%] bg-white ">
    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-2">CONFIRM YOUR NUMBER</h1>
    <p class="text-gray-500 mb-6 text-lg whitespace-nowrap">Enter the 6-digit code we just sent to your email address.
    </p>

    <!-- Form -->
    <form action="{{ route('password.reset') }}" method="POST" class="space-y-4">
        @csrf

        <div class="flex gap-2">
            @for ($i = 0; $i < 6; $i++) <input type="text" maxlength="1"
                class="w-10 h-10 border text-center text-lg otp-input focus:ring-orange-500 focus:border-orange-500 rounded"
                inputmode="numeric" pattern="[0-9]*">
                @endfor
        </div>

        <!-- Hidden field that stores the combined OTP -->
        <input type="hidden" name="otp" id="otp-value">

        <!-- Keep the email -->
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="flex flex-col mt-4">
            <a href="{{ route('password.email') }}" class="mb-5 text-sm text-gray-600 hover:underline">Didn’t get a
                code? <span class="text-black font-semibold">Resend Code</span></a>
            <button type="submit"
                class="text-white bg-orange-500 hover:bg-orange-600 rounded-3xl px-8 py-2 font-semibold shadow-md w-fit">
                Send
            </button>
        </div>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const inputs = document.querySelectorAll(".otp-input");
            const otpField = document.getElementById("otp-value");
            const form = document.querySelector("form");

            inputs.forEach((input, index) => {
                input.addEventListener("input", () => {
                    input.value = input.value.replace(/[^0-9]/g, ""); // only numbers
                    if (input.value && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });

                input.addEventListener("keydown", (e) => {
                    if (e.key === "Backspace" && !input.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });

            // On form submit, collect OTP digits
            form.addEventListener("submit", (e) => {
                let otp = "";
                inputs.forEach(input => otp += input.value);
                otpField.value = otp; // set hidden field
            });
        });
    </script>

</div>

@endsection
