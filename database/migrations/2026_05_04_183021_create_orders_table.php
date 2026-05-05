<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Utama Pesanan
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pengguna')->constrained('users')->onDelete('cascade');
            $table->string('id_invoice', 50);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('biaya_kirim', 10, 2)->default(0);
            $table->decimal('diskon', 10, 2)->default(0);
            $table->decimal('total_akhir', 10, 2);
            $table->integer('jumlah_produk');
            $table->string('metode_pembayaran', 50);
            $table->enum('status_pembayaran', ['pending', 'lunas', 'gagal'])->default('pending');
            $table->enum('status_pesanan', ['diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('diproses');
            $table->timestamps();
        });

        // Tabel Detail Pesanan
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail_pesanan');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->string('nama_produk', 150);
            $table->decimal('harga_satuan', 10, 2);
            $table->integer('jumlah');
            $table->string('info_ukuran', 50)->nullable();
            $table->string('info_opsi', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};
