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
    Schema::create('kupon', function (Blueprint $table) {
        $table->id('id_kupon');
        $table->string('kode_kupon')->unique();
        $table->enum('jenis', ['persen', 'nominal']);
        $table->integer('nilai');
        $table->date('tgl_kadaluarsa');
        $table->integer('kuota')->default(0);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kupon');
    }
};
