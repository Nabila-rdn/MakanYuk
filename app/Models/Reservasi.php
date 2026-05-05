<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';
    protected $fillable = ['id_pengguna', 'tanggal_reservasi', 'jam_reservasi', 'jumlah_orang', 'status', 'catatan'];

    public function user() {
    return $this->belongsTo(User::class, 'id_pengguna');
}
}
