<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
 public function login(Request $request)
{
    $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $username = $request->input('username');

    // simpan ke session
    $request->session()->put('username', $username);

    return redirect()->route('dashboard');
}

public function dashboard(Request $request)
{
    $username = $request->session()->get('username');
    return view('dashboard', compact('username'));
}

public function profile(Request $request)
{
    $username = $request->session()->get('username');
    return view('profile', compact('username'));
}
    public function pengelolaan(Request $request)
    {
        $data_produk = [
            ['nama' => 'Sawi Putih', 'harga' => 20000, 'stok' => 50 , 'gambar' => 'sawi.png'], 
            ['nama' => 'Sawi Biasa', 'harga' => 10000, 'stok' => 50 , 'gambar' => 'sawi_hijau.png'], 
            ['nama' => 'Jagung', 'harga' => 15000, 'stok' => 40 , 'gambar' => 'jagung1.png'],
            ['nama' => 'Tomat', 'harga' => 10000, 'stok' => 30, 'gambar' => 'tomat.png'],
            ['nama' => 'Benih Jagung', 'harga' => 30000, 'stok' => 25, 'gambar' => 'benih_jagung.png'],
            ['nama' => 'Benih Sawi', 'harga' => 15000, 'stok' => 30, 'gambar' => 'benih_sawi.png'],
            ['nama' => 'Pupuk Petroganik', 'harga' => 25000, 'stok' => 30, 'gambar' => 'pupuk_petroganik.png'],
            ['nama' => 'Pupuk Phonska', 'harga' => 22000, 'stok' => 20, 'gambar' => 'pupuk_phonska.png'],
        ];
        return view('pengelolaan', compact('data_produk'));
    }

    public function logout(Request $request)
    {
        return view('login');
    }
}
