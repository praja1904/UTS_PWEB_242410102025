<nav class="bg-[#b3cff9] shadow-md p-4 items-center">
    <div class="container flex justify-between items-center">
        <div>
            <a href="{{ route('dashboard', ['username' => $username]) }}" class="text-2xl font-bold text-[#063b69]">Agricola</a>
        </div>
        <div>
            <div class="flex items-center">
                <a href="{{ route('dashboard', ['username' => $username]) }}"
                class="text-[#3280bc] font-bold hover:text-[#e6f3ff] mx-2 px-2 py-0.5 rounded-lg bg-[#e6f3ff] hover:bg-[#2137de]">
                Dashboard
                </a>
                <a href="{{ route('profile') }}"
                class="text-[#3280bc] font-bold hover:text-[#e6f3ff] mx-2 px-2 py-0.5 rounded-lg bg-[#e6f3ff] hover:bg-[#2137de]">
                Profile
                </a>
                <a href="{{ route('pengelolaan') }}"
                class="text-[#3280bc] font-bold hover:text-[#e6f3ff] mx-2 px-2 py-0.5 rounded-lg bg-[#e6f3ff] hover:bg-[#2137de]">
                Pengelolaan
                </a>
            </div>
        </div>
        <div>
            <div class="flex items-center">
                <a href="{{ route('logout') }}" class="text-red-500 font-bold hover:text-red-700 mx-4">Logout</a>
            </div>
        </div>
    </div>
</nav>

