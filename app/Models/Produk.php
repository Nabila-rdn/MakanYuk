<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'slug',        // <--- TAMBAHKAN INI SAYANG
        'harga',
        'deskripsi',
        'foto',
        'status'       // <--- TAMBAHKAN INI JUGA
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Relasi ke ukuran (jika ada)
    public function ukurans()
    {
        return $this->hasMany(UkuranProduk::class, 'id_produk');
    }

    // Relasi ke opsi/topping (jika ada)
    public function opsis()
    {
        return $this->hasMany(OpsiProduk::class, 'id_produk');
    }
}
