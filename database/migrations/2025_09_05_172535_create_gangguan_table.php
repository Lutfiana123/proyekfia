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
        // Cek dulu apakah tabel 'gangguan' sudah ada atau belum
        if (!Schema::hasTable('gangguan')) {
            Schema::create('gangguan', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->enum('status', ['Pending', 'Selesai'])->default('Pending');
                $table->date('tanggal_laporan')->nullable();
                $table->string('pelapor')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cek dulu apakah tabel ada sebelum menghapus
        if (Schema::hasTable('gangguan')) {
            Schema::dropIfExists('gangguan');
        }
    }
};