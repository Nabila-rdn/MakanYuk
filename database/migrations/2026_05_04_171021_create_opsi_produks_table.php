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
    Schema::create('opsi_produk', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_produk')->constrained('produk', 'id_produk')->onDelete('cascade');
        $table->string('nama_opsi'); // Contoh: Ekstra Keju, Coklat Lumer
        $table->integer('harga_opsi');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opsi_produks');
    }
};
