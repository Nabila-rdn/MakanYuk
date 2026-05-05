<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UlasanController extends Controller
{
   public function store(Request $request) {
    $request->validate([
        'id_produk' => 'required',
        'rating'    => 'required|integer|min:1|max:5',
        'komentar'  => 'required|string|min:5',
    ]);

    // Pakai Auth facade (tambahkan use Illuminate\Support\Facades\Auth; di atas)
    // Atau ambil langsung dari $request->user()
    $userId = $request->user()->id;

    \App\Models\Ulasan::create([
        'id_pengguna' => $userId,
        'id_produk'   => $request->id_produk,
        'rating'      => $request->rating,
        'komentar'    => $request->komentar,
    ]);

    return back()->with('success', 'Terima kasih atas ulasannya.');
}
}
