<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiProduk extends Model
{
    protected $table = 'opsi_produk';
    protected $fillable = ['id_produk', 'nama_opsi', 'harga_opsi'];
}
