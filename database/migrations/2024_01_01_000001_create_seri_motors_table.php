<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seri_motors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_seri');        // e.g. Ninja, Z, Versys, W
            $table->string('kategori');          // e.g. Sport, Naked, Adventure, Classic
            $table->text('deskripsi')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        // Tambah foreign key ke tabel motors
        Schema::table('motors', function (Blueprint $table) {
            $table->foreignId('seri_motor_id')
                  ->nullable()
                  ->constrained('seri_motors')
                  ->nullOnDelete()
                  ->after('seri');
        });
    }

    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            $table->dropForeign(['seri_motor_id']);
            $table->dropColumn('seri_motor_id');
        });

        Schema::dropIfExists('seri_motors');
    }
};
