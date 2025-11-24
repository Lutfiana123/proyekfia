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
        Schema::table('rusak', function (Blueprint $table) {
            // Cek dulu apakah kolom 'gambar' sudah ada atau belum
            if (!Schema::hasColumn('rusak', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi_rusak');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rusak', function (Blueprint $table) {
            // Cek dulu apakah kolom ada sebelum menghapus
            if (Schema::hasColumn('rusak', 'gambar')) {
                $table->dropColumn('gambar');
            }
        });
    }
};