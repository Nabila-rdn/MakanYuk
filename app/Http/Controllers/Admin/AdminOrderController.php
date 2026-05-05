<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Mengubah status pesanan (Misal: dari diproses ke dikirim)
    public function updateStatus(Request $request, int $id)
    {
        $order = Pesanan::findOrFail($id);
        $order->update([
            'status_pesanan' => $request->status_pesanan,
            'status_pembayaran' => $request->status_pembayaran
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui ya sayang! ❤️');
    }
}
