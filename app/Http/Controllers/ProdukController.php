<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\UkuranProduk;
use App\Models\OpsiProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'id_kategori' => $request->id_kategori,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'status' => 'aktif',
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/produk', $nama_file);
            $data['foto'] = $nama_file;
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Menu dan Foto Berhasil Ditambah!');
    }

    public function edit(int $id)
    {
        // Load relasi ukurans dan opsis agar muncul di halaman edit
        $produk = Produk::with(['ukurans', 'opsis'])->findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data = [
            'id_kategori' => $request->id_kategori,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug($request->nama_produk),
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('foto')) {
            if ($produk->foto && Storage::exists('public/produk/' . $produk->foto)) {
                Storage::delete('public/produk/' . $produk->foto);
            }

            $file = $request->file('foto');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/produk', $nama_file);
            $data['foto'] = $nama_file;
        }

        $produk->update($data);

        // --- LOGIKA TAMBAH VARIASI (UKURAN) ---
        if ($request->filled('ukuran_baru')) {
            $produk->ukurans()->create([
                'nama_ukuran' => $request->ukuran_baru,
                'tambahan_harga' => $request->harga_ukuran ?? 0,
            ]);
        }

        // --- LOGIKA TAMBAH VARIASI (TOPPING) ---
        if ($request->filled('topping_baru')) {
            $produk->opsis()->create([
                'nama_opsi' => $request->topping_baru,
                'harga_opsi' => $request->harga_topping ?? 0,
            ]);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Menu dan Variasi Berhasil Diperbarui!');
    }

    public function destroy(int $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->foto && Storage::exists('public/produk/' . $produk->foto)) {
            Storage::delete('public/produk/' . $produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Menu dan file foto berhasil dihapus selamanya!');
    }
}
