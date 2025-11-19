<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        // Ambil data produk dari form
        $nama = $request->input('nama');
        $harga = $request->input('harga');

        // Simpan ke session sebagai contoh sederhana
        $cart = session()->get('cart', []);
        $cart[] = [
            'nama' => $nama,
            'harga' => $harga,
        ];
        session(['cart' => $cart]);

        return redirect()->back()->with('success', "$nama berhasil ditambahkan ke keranjang!");
    }
}
