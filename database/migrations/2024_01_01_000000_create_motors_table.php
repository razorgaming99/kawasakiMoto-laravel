<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_motor');
            $table->string('seri');          // e.g. Ninja, Z, Versys, W
            $table->integer('tahun');
            $table->integer('cc');
            $table->decimal('harga', 15, 2);
            $table->string('warna');
            $table->integer('tenaga_hp');
            $table->string('tipe_mesin');    // e.g. 2-silinder DOHC
            $table->string('transmisi');     // e.g. Manual 6-percepatan
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
