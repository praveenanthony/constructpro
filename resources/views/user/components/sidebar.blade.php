<div class="fixed top-0 left-0 w-[20%] h-screen bg-[#1E2023] p-5 text-white flex flex-col">
    <!-- Logo -->
    <div>
        <img src="{{ asset('icons/dashboard-logo.png') }}" alt="">
    </div>

    <!-- Menu Items -->
    <div class="mt-8 flex flex-col space-y-1 overflow-y-auto thin-scrollbar flex-1 pr-1">
        <div class="mx-auto flex flex-col">
            <img id="previewImage"
                src="{{ auth()->user()->client->profile_img ? asset('storage/' . auth()->user()->client->profile_img) : asset('images/upload.png') }}"
                alt="{{auth()->user()->client->profile_img}}" class="rounded-full w-40 h-40">
            <p class="text-center mt-5">{{ ucwords(auth()->user()->client->f_name . ' ' .
                auth()->user()->client->l_name) }}
            </p>
            <p class="text-sm text-center mb-5 mt-1 text-gray-300">{{ ucwords(auth()->user()->email) }}
            </p>
        </div>

        <div class="flex flex-col space-y-1 flex-1 pr-1 whitespace-nowrap">

            <a href="{{ route('user.dashboard') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/dashboard.png') }}" alt="">
                <p>Dashboard</p>
            </a>
            <a href="{{ route('user.project') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/Project.png') }}" alt="">
                <p>Project</p>
            </a>
            <a href="{{ route('user.document') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/doc.png') }}" alt="">
                <p>Document</p>
            </a>
            <a href="{{ route('user.setting') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/Setting.png') }}" alt="">
                <p>Setting</p>
            </a>
            <a href="{{ route('user.support') }}" class="flex gap-2 items-center hover:bg-[#313235] p-2 rounded">
                <img src="{{ asset('icons/question.png') }}" alt="">
                <p>Support</p>
            </a>
        </div>
        <!-- Logout Button -->
        <a href="{{ route('logout') }}" class="fixed bottom-0 flex gap-2 items-center p-2 hover:bg-[#2a2b2e] rounded">
            <img src="{{ asset('icons/Logout.png') }}" alt="">
            <p class="text-orange-500">Logout</p>
        </a>
    </div>
</div>
