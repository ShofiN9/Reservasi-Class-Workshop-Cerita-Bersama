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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');         // untuk path file gambar
            $table->text('keterangan');       // deskripsi atau informasi kelas
            $table->date('tanggal');
            $table->time('jam');
            $table->string('tempat');
            $table->integer('kuota');         // jumlah maksimal peserta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
