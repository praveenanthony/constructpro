<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>ConStructPro</title>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="w-screen min-h-screen h-full flex">
        <div class="relative w-auto bg-cover bg-center"
            style="background-image: url('{{ asset('images/loginPhoto.png') }}')">

            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/70"></div>

            <!-- Optional content inside -->
            <div class="relative z-10 flex flex-col text-white p-8">
                <img class="h-16 w-fit" src="{{ asset('icons/logo.png') }}" alt="">
                <div class="mt-10 text-5xl font-semibold flex flex-col gap-2 whitespace-nowrap">
                    <p>DO IT <span class="text-orange-500">NOW</span></p>
                    <p>SOMTIMES <span class="text-orange-500">LATER</span></p>
                    <p>BECOMES <span class="text-orange-500">NEVER</span></p>
                </div>
                <div class="flex gap-3 mt-8">
                    <a href="#"><img class="w-7" src="{{ asset('icons/Facebook.png') }}" alt=""></a>
                    <a href="#"><img class="w-7" src="{{ asset('icons/Instagram.png') }}" alt=""></a>
                    <a href="#"><img class="w-7" src="{{ asset('icons/Linkedin.png') }}" alt=""></a>
                    <a href="#"><img class="w-7" src="{{ asset('icons/X.png') }}" alt=""></a>
                </div>
                <div class="fixed bottom-3">
                    <p>Terms & Conditions | Privacy Policy</p>
                </div>
            </div>
        </div>
        <div class="w-[70%] pt-8 pl-28 pr-12">
            <div class="flex w-full justify-between items-center">
                <div><a href="{{ route('home') }}">
                        < Go to home</a>
                </div>
                <div class="flex gap-3 items-center">
                    <p>Don’t have an account?</p>
                    <a href="{{ route('register') }}" class="border border-orange-500 text-orange-500 rounded-lg px-3 py-1">Get started</a>
                </div>
            </div>
            @yield('auth-layout')
            <img class="fixed bottom-0 right-0 w-40" src="{{ asset('images/loginPhoto2.png') }}" alt="">
        </div>
    </div>


    <!-- SweetAlert2 JavaScript -->
    <script>
        // Check if there are any success or error messages in the session
        @if (session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'Okay'
            });
        @elseif (session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'Okay'
            });
        @endif
    </script>
</body>

</html>
