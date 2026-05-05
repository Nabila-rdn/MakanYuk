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
        Schema::create('kategori', function (Blueprint $table) {
        $table->id('id_kategori'); // Primary Key sesuai ERD
        $table->string('nama_kategori', 100);
        $table->string('slug', 150);
        $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        $table->boolean('tampil_di_beranda')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
