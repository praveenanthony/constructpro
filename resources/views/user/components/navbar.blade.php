<div class="py-1 border-b">
    <div class="px-4 flex items-center">
        <div class="w-[60%] flex justify-between">
            <div>
                <p class="font-semibold">{{ ucwords(str_replace('_', ' ', auth()->user()->position)) }}</p>
                <p class="text-sm">{{ ucwords(auth()->user()->client->f_name . ' ' . auth()->user()->client->l_name) }}
                </p>
            </div>

            <div class="flex bg-[#fcf4ef] rounded-3xl px-4 my-1 py-1 gap-2 ml-20">
                <img class="w-5" src="{{ asset('icons/magnifier.svg') }}" alt="">
                <input type="text" class="w-full bg-transparent outline-none placeholder:text-gray-400"
                    placeholder="Search here...">
            </div>
        </div>
        <div class="w-[40%]">
            <div class="flex justify-end bg-white">

                <form action="#">
                    <button id="notificationButton" type="submit"
                        class="relative p-2 text-gray-600 hover:text-blue-600 hover:bg-gray-100 rounded-full transition">
                        <img src="{{ asset('icons/bell.png') }}" alt="Notifications" class="w-6 h-6">
                        {{-- <span class="absolute top-1 right-1 block w-2 h-2 bg-orange-500 rounded-full animate-pusel"> --}}

                        </span>
                    </button>
                </form>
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
