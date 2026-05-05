<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UkuranProduk extends Model
{

    protected $table = 'ukuran_produk';

    protected $fillable = ['id_produk', 'nama_ukuran', 'tambahan_harga'];
}
