<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('reservasi', function (Blueprint $table) {
        $table->id('id_reservasi');
        $table->foreignId('id_pengguna')->constrained('users'); // Hubungkan ke tabel user kamu
        $table->date('tanggal_reservasi');
        $table->time('jam_reservasi');
        $table->integer('jumlah_orang');
        $table->string('nomor_meja')->nullable();
        $table->enum('status', ['pending', 'disetujui', 'dibatalkan'])->default('pending');
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
