<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kupon;

class CartController extends Controller
{

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }


    public function add(Int $id)
    {
        $produk = Produk::findOrFail($id);
        $cart = session()->get('cart', []);


        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "id_produk" => $produk->id_produk,
                "nama_produk" => $produk->nama_produk,
                "quantity" => 1,
                "harga" => $produk->harga,
                "foto" => $produk->foto
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Berhasil ditambah ke keranjang!');
    }

    public function applyKupon(Request $request)
{
    $request->validate(['kode' => 'required']);


    $kupon = Kupon::where('kode_kupon', $request->kode)
                  ->where('tgl_kadaluarsa', '>=', now())
                  ->where('kuota', '>', 0)
                  ->first();

    if (!$kupon) {
        return back()->with('error', 'Kupon tidak valid atau sudah habis, sayang! 😢');
    }

    // Simpan info kupon ke dalam Session agar harga total bisa terpotong
    session(['diskon' => [
        'kode' => $kupon->kode_kupon,
        'nilai' => $kupon->nilai,
        'jenis' => $kupon->jenis
    ]]);

    return back()->with('success', 'Hore! Diskon berhasil dipasang.');
}
}
