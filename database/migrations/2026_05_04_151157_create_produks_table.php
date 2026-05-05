<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
        $table->id('id_produk');
        $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori');
        $table->string('nama_produk', 150);
        $table->string('slug', 150);
        $table->string('gambar_thumbnail', 255)->nullable();
        $table->text('deskripsi');
        $table->decimal('harga', 10, 2);
        $table->decimal('harga_diskon', 10, 2)->nullable();
        $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
