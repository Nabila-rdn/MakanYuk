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
    Schema::create('ulasan', function (Blueprint $table) {
        $table->id('id_ulasan');
        $table->foreignId('id_pengguna')->constrained('users');
        $table->foreignId('id_produk')->constrained('produk', 'id_produk');
        $table->integer('rating')->default(5); // Skala 1-5
        $table->text('komentar')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
