<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{

    public function create() {
        return view('admin.kategori.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_kategori' => 'required']);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
            'status' => 'aktif',
            'tampil_di_beranda' => 1
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Kategori Berhasil!');
    }
}
