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
    Schema::create('ukuran_produk', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
        $table->string('nama_ukuran'); // Contoh: S, M, L atau Reguler, Large
        $table->integer('tambahan_harga')->default(0); // Harga tambahan untuk ukuran ini
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ukuran_produks');
    }
};
