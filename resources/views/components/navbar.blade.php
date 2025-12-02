<div class="py-1 border-b">
    <div class="px-4 flex items-center">
        <div class="w-[70%] flex">
            <div>
                <p class="font-semibold">{{ 
                        auth()->user()->position === 'quality_supervisor'
                        ? 'Quantity Surveyor'
                        : ucwords(str_replace('_', ' ', auth()->user()->position))
                    }}
                </p>
                <p class="text-sm">
                    {{ ucwords(auth()->user()->employee->f_name . ' ' . auth()->user()->employee->l_name) }}</p>
            </div>

            <div class="flex bg-[#fcf4ef] rounded-3xl px-4 my-1 py-1 gap-2 ml-20">
                <img class="w-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
                <input type="text" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                    placeholder="Search here...">
            </div>
        </div>
        <div class="w-[30%]">
            <div class="flex justify-end bg-white">
                <div class="flex items-center gap-4 px-4">
                    <!-- Chat Icon with Dropdown -->
                    <div class="relative inline-block text-left">
                        <!-- Button -->
                        <button id="chatBtn"
                            class="relative p-2 text-gray-600 hover:text-blue-600 hover:bg-gray-100 rounded-full transition">
                            <img src="{{ asset('icons/Chat.png') }}" alt="Chat" class="w-6 h-6">
                            <span
                                class="absolute top-1 right-1 block w-2 h-2 bg-green-500 rounded-full animate-pusel"></span>
                        </button>

                        <!-- Dropdown -->
                        <div id="chatDropdown"
                            class="hidden absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="px-4 py-2 bg-gray-100 font-semibold text-gray-700">Messages</div>
                            {{-- <ul class="max-h-60 overflow-y-auto">
                                <li class="p-3 hover:bg-gray-100 cursor-pointer">
                                    <p class="text-sm font-medium">John Doe</p>
                                    <p class="text-xs text-gray-500 truncate">Hey, are we still on for
                                        tomorrow?</p>
                                </li>
                                <li class="p-3 hover:bg-gray-100 cursor-pointer">
                                    <p class="text-sm font-medium">Jane Smith</p>
                                    <p class="text-xs text-gray-500 truncate">Sure, I’ll send it over.</p>
                                </li>
                                <li class="p-3 hover:bg-gray-100 cursor-pointer">
                                    <p class="text-sm font-medium">Michael</p>
                                    <p class="text-xs text-gray-500 truncate">Don’t forget the meeting at 3
                                        PM.</p>
                                </li>
                            </ul>

                            <div class="px-4 py-2 text-center bg-gray-100">
                                <a href="#" class="text-sm text-blue-600 hover:underline">View All</a>
                            </div> --}}
                        </div>
                    </div>

                    <!-- Script -->
                    <script>
                        const chatBtn = document.getElementById("chatBtn");
                        const chatDropdown = document.getElementById("chatDropdown");
                        chatBtn.addEventListener("click", () => {
                            chatDropdown.classList.toggle("hidden");
                        });
                        // Hide dropdown if clicked outside
                        document.addEventListener("click", (e) => {
                            if (!chatBtn.contains(e.target) && !chatDropdown.contains(e.target)) {
                                chatDropdown.classList.add("hidden");
                            }
                        });
                    </script>


                    <!-- Divider -->
                    <div class="h-6 border-l border-gray-300"></div>

                    <!-- Notification Bell -->
                    <div class="relative">
                        <form action="{{ route('notification') }}">
                            <button id="notificationButton" type="submit"
                                class="relative p-2 text-gray-600 hover:text-blue-600 hover:bg-gray-100 rounded-full transition">
                                <img src="{{ asset('icons/bell.png') }}" alt="Notifications" class="w-6 h-6">
                                <span
                                    class="absolute top-1 right-1 block w-2 h-2 bg-orange-500 rounded-full animate-pusel">

                                </span>
                            </button>
                        </form>
                        <!-- Dropdown -->
                        {{-- <div id="notificationDropdown"
                            class="hidden absolute right-0 mt-3 w-80 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-50 animate-fade">

                            <div class="px-4 py-2 bg-gray-100 font-semibold text-gray-700">
                                Notifications
                            </div>

                            <ul class="max-h-60 overflow-y-auto divide-y divide-gray-100">
                                <li class="px-4 py-3 hover:bg-gray-50 flex items-start gap-3">
                                    <div class="w-2 h-2 mt-2 bg-orange-500 rounded-full"></div>
                                    <div>
                                        <p class="text-sm text-gray-700">New order placed</p>
                                        <p class="text-xs text-gray-400">2 mins ago</p>
                                    </div>
                                </li>
                                <li class="px-4 py-3 hover:bg-gray-50 flex items-start gap-3">
                                    <div class="w-2 h-2 mt-2 bg-blue-500 rounded-full"></div>
                                    <div>
                                        <p class="text-sm text-gray-700">Server updated successfully</p>
                                        <p class="text-xs text-gray-400">10 mins ago</p>
                                    </div>
                                </li>
                                <li class="px-4 py-3 hover:bg-gray-50 flex items-start gap-3">
                                    <div class="w-2 h-2 mt-2 bg-green-500 rounded-full"></div>
                                    <div>
                                        <p class="text-sm text-gray-700">New message from John</p>
                                        <p class="text-xs text-gray-400">30 mins ago</p>
                                    </div>
                                </li>
                            </ul>

                            <div class="px-4 py-2 text-center bg-gray-100">
                                <a href="#" class="text-sm text-blue-600 hover:underline">View All</a>
                            </div>
                        </div> --}}
                    </div>

                    <!-- Divider -->
                    <div class="h-6 border-l border-gray-300"></div>

                    <!-- Dark Mode -->
                    <a href="{{ route('home') }}"
                        class="p-2 text-gray-600 hover:text-yellow-500 hover:bg-gray-100 rounded-full transition">
                        <img src="{{ asset('icons/world.png') }}" alt="Dark Mode" class="w-6 h-6">
                    </a>
                </div>


                <!-- User Profile -->
                {{-- <div
                    class="flex items-center gap-2 pl-1 pr-1 py-1 border border-gray-300 rounded-full hover:shadow-md transition cursor-pointer">
                    <img src="{{ asset('icons/Menu.png') }}" alt="Menu" class="w-6 h-6 opacity-70 hover:opacity-100">
                    <img src="{{ asset('images/default.png') }}" alt="Profile"
                        class="w-8 h-8 rounded-full border border-gray-200">
                </div> --}}
            </div>

            <script>
                const btn = document.getElementById("notificationButton");
                const dropdown = document.getElementById("notificationDropdown");
                btn.addEventListener("click", () => {
                    dropdown.classList.toggle("hidden");
                });
                window.addEventListener("click", (e) => {
                    if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.add("hidden");
                    }
                });
            </script>

        </div>

    </div>
</div>