<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="w-full h-full flex">
        @include('user.components.sidebar')
        <div class="w-[80%] container ml-[20%]">
            @include('user.components.navbar')
            <div class="p-4 overflow-y-auto">
                @yield('user-layout')
            </div>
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
