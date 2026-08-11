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
        Schema::create('data_cetaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kode_cetak')->unique();
            $table->string('nama_dokumen');
            $table->string('nama_pemohon');
            $table->enum('jenis_cetak', ['dokumen', 'poster', 'banner', 'foto', 'lainnya']);
            $table->enum('ukuran_kertas', ['A2', 'A3', 'A4', 'A5', 'F4', '10R', 'Custom']);
            $table->string('ukuran_custom')->nullable();
            $table->enum('mode_warna', ['warna', 'hitam_putih']);
            $table->integer('jumlah_lembar');
            $table->integer('jumlah_eksemplar')->default(1);
            $table->enum('status', ['antrian', 'proses', 'selesai', 'dibatalkan'])->default('antrian');
            $table->date('tanggal_cetak');
            $table->string('file_dokumen')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_cetaks');
    }
};
