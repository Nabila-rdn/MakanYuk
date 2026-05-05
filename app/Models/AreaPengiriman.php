<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaPengiriman extends Model
{
    protected $table = 'area_pengiriman';
    protected $fillable = ['nama_area', 'ongkir', 'is_aktif'];
}
