<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_pengguna', 'id_invoice', 'subtotal', 'biaya_kirim',
        'diskon', 'total_akhir', 'jumlah_produk',
        'metode_pembayaran', 'status_pembayaran', 'status_pesanan'
    ];

    // Relasi: Satu pesanan punya banyak detail
    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    // Relasi: Pesanan dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }
}
