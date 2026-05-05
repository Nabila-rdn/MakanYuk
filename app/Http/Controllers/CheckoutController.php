<?php

namespace App\Models;
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function prosesCheckout(Request $request)
    {
        DB::beginTransaction();

        try {

            $pesanan = Pesanan::create([
                'id_pengguna' => Auth::id(),
                'id_invoice' => 'INV-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                'subtotal' => $request->subtotal,
                'biaya_kirim' => 10000, // Misal ongkir flat
                'diskon' => 0,
                'total_akhir' => $request->subtotal + 10000,
                'jumlah_produk' => $request->total_item,
                'metode_pembayaran' => $request->metode_bayar,
                'status_pembayaran' => 'pending',
                'status_pesanan' => 'diproses',
            ]);

            foreach ($request->items as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $item['id_produk'],
                    'nama_produk' => $item['nama_produk'],
                    'harga_satuan' => $item['harga'],
                    'jumlah' => $item['qty'],
                ]);
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Aduh, ada masalah: ' . $e->getMessage());
        }
    }
}
