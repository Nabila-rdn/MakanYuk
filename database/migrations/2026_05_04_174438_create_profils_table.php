<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat tabel profil sesuai skema image_560bc3.png
     */
    public function up(): void
    {
        Schema::create('profil', function (Blueprint $table) {
            $table->id('id_profil'); // Primary Key (PK)
            $table->foreignId('id_pengguna')->constrained('users')->onDelete('cascade'); // Foreign Key (FK)
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('foto')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        }); // Kurung penutup ini harus rapi agar tidak error 'unexpected token public'
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nama tabel harus 'profil' sesuai dengan fungsi up di atas
        Schema::dropIfExists('profil');
    }
};
