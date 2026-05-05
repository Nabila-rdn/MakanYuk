<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail_pesanan';

    protected $fillable = [
        'id_pesanan', 'id_produk', 'nama_produk',
        'harga_satuan', 'jumlah', 'info_ukuran', 'info_opsi'
    ];

    // Relasi: Detail ini milik sebuah Pesanan
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    // Relasi: Detail ini merujuk ke satu Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
