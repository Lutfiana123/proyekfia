<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kerusakan', function (Blueprint $table) {
            $table->id('id_rusak');
            $table->unsignedBigInteger('id_barang')->nullable();
            $table->string('nip')->nullable();
            $table->string('petugas_penerima')->nullable();
            $table->date('tanggal_lapor')->nullable();
            $table->text('deskripsi_rusak')->nullable();
            $table->string('petugas_kembali')->nullable();
            $table->string('petugas_perbaikan')->nullable();
            $table->string('level')->nullable();
            $table->string('penanganan')->nullable();
            $table->string('status')->nullable();
            $table->boolean('unduh_cetak')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerusakan');
    }
};
