<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profil';
    protected $primaryKey = 'id_profil';
    protected $fillable = [
        'id_pengguna',
        'jenis_kelamin',
        'tanggal_lahir',
        'foto',
        'bio'
    ];

    // Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }
}
