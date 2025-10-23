@extends('layouts.app')
@section('content')
<div class="flex h-screen">
    <div class="w-64 bg-[#69aaf5] shadow-md h-full">
        <div class="p-4">
            <h2 class="text-2xl font-bold text-gray-800 text-center">Agricola</h2>
        </div>
        <ul class="p-4">
            <li class="mb-2">
                <a href="{{ route('dashboard', ['username' => $username]) }}" class="block px-4 py-2 text-[#062769] font-bold hover:bg-[#e6f3ff] hover:text-[#062769] rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#e6f3ff]' : '' }}">
                    Dashboard
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('profile', ['username' => $username]) }}" class="block px-4 py-2 text-[#062769] font-bold hover:bg-[#e6f3ff] hover:text-[#062769] rounded-lg {{ request()->routeIs('profile') ? 'bg-[#e6f3ff]' : '' }}">
                    Profile
                </a>
            </li>
            <li class="mb-2">
                <a href="{{ route('pengelolaan') }}" class="block px-4 py-2 text-[#062769] font-bold hover:bg-[#e6f3ff] hover:text-[#062769] rounded-lg {{ request()->routeIs('pengelolaan') ? 'bg-[#e6f3ff]' : '' }}">
                    Pengelolaan
                </a>
            </li>
            <li class="mt-4">
                <a href="{{ route('logout') }}" class="block px-4 py-2 text-red-500 font-bold hover:bg-red-100 hover:text-red-700 rounded-lg">
                    Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="flex-1 bg-blue-100 shadow-md rounded px-8 pt-6 pb-8 mx-4 my-2 h-full">
        <h2 class="text-lg font-bold mb-4">Dashboard</h2>
        <p class="text-gray-700">Hai <span class="font-semibold">{{ $username }}</span>, selamat datang di website Agricola!</p>
        <div class="mt-4 flex flex-row gap-4">
            <div class="bg-[#b3cbf9] p-4 rounded shadow-md w-56 h-52">
                <h3 class="text-lg font-bold mb-2 text-[#062769]">Total Kategori</h3>
                <p class="text-gray-700">Jumlah kategori Agricola</p>
                <h4 class="text-8xl font-bold text-center mt-2 text-blue-800">4</h4>
            </div>
            <div class="bg-[#b3cbf9] p-4 rounded shadow-md w-56 h-52">
                <h3 class="text-lg font-bold mb-2 text-[#062769]">Total Produk</h3>
                <p class="text-gray-700">Jumlah produk Agricola</p>
                <h4 class="text-8xl font-bold text-center mt-2 text-blue-800">8</h4>
            </div>
            <div class="bg-[#b3cbf9] p-4 rounded shadow-md w-56 h-52">
                <h3 class="text-lg font-bold mb-2 text-[#062769]">Total Penjualan</h3>
                <p class="text-gray-700">Penjualan Agricola</p>
                <h4 class="text-8xl font-bold text-center mt-2 text-blue-800">172</h4>
            </div>
            <div class="bg-[#b3cbf9] p-4 rounded shadow-md w-56 h-52">
                <h3 class="text-lg font-bold mb-2 text-[#062769]">Total Profit</h3>
                <p class="text-gray-700">Profit Agricola</p>
                <h4 class="text-6xl font-bold text-center mt-5 text-blue-800">1.800k</h4>
            </div>
        </div>
        <div class="bg-[#b3cbf9] px-4 py-1 rounded shadow-md mt-4 h-56">
            <h3 class="text-[#062769] mt-2 text-lg font-bold">Kategori Produk</h3>
            <div class="mt-4 flex flex-row gap-4 justify-center">
                <div class="bg-[#e6f5ff] px-2 py-1 rounded shadow-md w-48 h-36">
                    <h3 class="text-[#062769] text-base font-semibold mb-2 justify-center">Sayur</h3>
                    <div class="flex justify-center">
                        <img src="{{ asset('images/Sawi_Putih.jpeg') }}" alt="Sayur" class="rounded w-auto h-20 shadow-md">
                    </div>
                </div>
                <div class="bg-[#e6f5ff] px-2 py-1 rounded shadow-md w-48 h-36">
                    <h3 class="text-[#062769]text-base font-semibold mb-2">Buah</h3>
                    <div class="flex justify-center">
                        <img src="{{ asset('images/Jagung.png') }}" alt="Buah" class="rounded w-auto h-20 shadow-md">
                    </div>
                </div>
                <div class="bg-[#e6f5ff] px-2 py-1 rounded shadow-md w-48 h-36">
                    <h3 class="text-[#062769] text-base font-semibold mb-2">Benih</h3>
                    <div class="flex justify-center">
                        <img src="{{ asset('images/benih.jpeg') }}" alt="Benih" class="rounded w-auto h-20 shadow-md">
                    </div>
                </div>
                <div class="bg-[#e6f5ff] px-2 py-1 rounded shadow-md w-48 h-36">
                    <h3 class="text-[#062769] text-base font-semibold mb-2">Pupuk</h3>
                    <div class="flex justify-center">
                        <img src="{{ asset('images/pupuk.jpg') }}" alt="pupuk" class="rounded w-auto h-20 shadow-md">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
