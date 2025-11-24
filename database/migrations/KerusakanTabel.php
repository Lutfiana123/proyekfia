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
        Schema::create('kerusakan', function (Blueprint $table) {
            $table->id();
            $table->string('id_rusak')->unique();
            $table->string('id_barang');
            $table->string('nip');
            $table->string('petugas_penerima');
            $table->date('tanggal_lapor');
            $table->text('deskripsi_rusak');
            $table->string('petugas_kembali')->nullable();
            $table->string('petugas_perbaikan')->nullable();
            $table->enum('level', ['ringan', 'sedang', 'berat'])->default('ringan');
            $table->text('penanganan')->nullable();
            $table->enum('status', ['pending', 'dalam_perbaikan', 'selesai', 'tidak_dapat_diperbaiki'])->default('pending');
            $table->string('unduh_cetak')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('id_barang')->references('id')->on('jenis_barang')->onDelete('cascade');
            $table->foreign('nip')->references('nip')->on('pegawai')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kerusakan');
    }
};