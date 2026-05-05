<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryFilter = $request->input('category');
        $kategoris = Kategori::all();

        $query = Produk::with('kategori')->where('status', 'aktif');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($categoryFilter) {
            $query->where('id_kategori', $categoryFilter);
        }

        $produks = $query->get();

        return view('welcome', compact('produks', 'kategoris'));
    }

    public function show(int $id)
{
    // Pastikan 'ukurans' dan 'opsis' ikut dipanggil (Eager Loading)
    $produk = Produk::with(['kategori', 'ukurans', 'opsis'])
                    ->where('status', 'aktif')
                    ->findOrFail($id);

    return view('detail_menu', compact('produk'));
}
}
