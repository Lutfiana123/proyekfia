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
        Schema::create('jenis_barang', function (Blueprint $table) {
            $table->string('id')->primary(); // BRG001, BRG002, etc
            $table->string('nama_barang');
            $table->string('merk')->nullable();
            $table->string('kategori')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->decimal('harga', 15, 2)->nullable();
            $table->year('tahun_beli')->nullable();
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->enum('status', ['aktif', 'non_aktif', 'dipinjam', 'maintenance'])->default('aktif');
            $table->timestamps();

            // Indexes
            $table->index(['kategori']);
            $table->index(['kondisi']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_barang');
    }
};