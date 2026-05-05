<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{

    public function store(Request $request)
    {
        // 1. Validasi inputannya dulu ya sayang
        $request->validate([
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi'     => 'required',
            'jumlah_orang'      => 'required|integer|min:1',
            'catatan'           => 'nullable|string',
        ]);

        // 2. Simpan ke database sesuai fillable di model
        Reservasi::create([
            'id_pengguna'       => Auth::id(),
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi'     => $request->jam_reservasi,
            'jumlah_orang'      => $request->jumlah_orang,
            'status'            => 'pending',
            'catatan'           => $request->catatan,
        ]);


        return back()->with('success', 'Reservasi berhasil dikirim! Tunggu konfirmasi admin ya.');
    }
}
