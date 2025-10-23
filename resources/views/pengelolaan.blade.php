@extends('layouts.app')
@section('content')
<x-navbar></x-navbar>

<div class="bg-blue-100 flex flex-col rounded-lg shadow-lg h-auto mx-4 mt-5 pb-8">
    <h1 class="text-lg font-bold text-center mt-5">Pengelolaan</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mx-6 mt-4">
        @foreach ($data_produk as $item)
            <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mt-6 flex flex-col items-center hover:shadow-xl transition">
                <div class="flex justify-center mb-3">
                    <img src="{{ asset('images/' . ($item['gambar'] ?? 'default.png')) }}" 
                         alt="{{ $item['nama'] }}" 
                         class="rounded w-24 h-24 object-cover shadow-md">
                </div>
                <p class="text-lg font-semibold text-[#062769] mb-2">{{ $item['nama'] }}</p>
                <p class="text-blue-500">Harga: {{ $item['harga'] }}</p>
                <p class="text-blue-500">Stok: {{ $item['stok'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
