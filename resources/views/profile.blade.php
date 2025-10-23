@extends('layouts.app')
@section('content')
<x-navbar></x-navbar>
<h2 class="text-xl text-[#062769] font-base mt-4 ml-2">Selamat datang, <span class="font-bold">{{ $username }}</span></h2>
<h1 class="text-2xl font-bold text-center mt-8">Profile</h1>
<div class="flex flex-row items-center mt-4 justify-center">
    <div class="bg-[#b3d7f9] p-4 rounded shadow-md w-64 h-64 flex flex-col justify-center items-center mx-4">
        <img src="{{ asset('images/profile_foto.png') }}" alt="Logo" class="w-42 rounded">
    </div>
    <div class="px-2 rounded w-auto h-64 flex flex-col ">
        <label class="text-lg font-bold text-[#062769]">Username :</label>
        <p class="text-gray-700 mb-2">{{ $username }}</p>
        <label class="text-lg font-bold text-[#062769]">Email :</label>
        <p class="text-gray-700 mb-2">admin2244@gmail.com</p>
        <label class="text-lg font-bold text-[#062769]">No. Telepon :</label>
        <p class="text-gray-700 mb-2">089510692542</p>
        <label class="text-lg font-bold text-[#062769]">Alamat :</label>
        <p class="text-gray-700 mb-2">Jl. Slamet Riyadi. 95, Jember</p>
    </div>
    <div class="px-2 rounded w-auto h-64 flex flex-col ">
        <label class="text-lg font-bold text-[#062769]">Role :</label>
        <p class="text-gray-700 mb-2">Admin Agricola</p>
        <label class="text-lg font-bold text-[#062769]">Jabatan</label>
        <p class="text-gray-700 mb-2">Admin Website</p>
        <label class="text-lg font-bold text-[#062769]">Tanggal Masuk :</label>
        <p class="text-gray-700 mb-2">21 Oktober 2025</p>
        <label class="text-lg font-bold text-[#062769]">Alamat :</label>
        <p class="text-gray-700 mb-2">Jl. Slamet Riyadi, Jember</p>
    </div>
</div>
@endsection
