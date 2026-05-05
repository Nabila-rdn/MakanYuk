<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori', 'slug', 'status', 'tampil_di_beranda'];

    // Relasi: Satu kategori punya banyak produk
    public function produks() {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }
}
