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
        'slug',
        'harga',
        'deskripsi',
        'foto',
        'status'
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function ukurans()
    {
        return $this->hasMany(UkuranProduk::class, 'id_produk');
    }


    public function opsis()
    {
        return $this->hasMany(OpsiProduk::class, 'id_produk');
    }
}
