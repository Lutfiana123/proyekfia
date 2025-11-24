<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (menambahkan kolom deleted_at).
     */
    public function up(): void
    {
        Schema::table('kerusakan', function (Blueprint $table) {
            if (!Schema::hasColumn('kerusakan', 'deleted_at')) {
                $table->softDeletes(); // otomatis bikin kolom deleted_at (nullable timestamp)
            }
        });
    }

    /**
     * Rollback migrasi (hapus kolom deleted_at).
     */
    public function down(): void
    {
        Schema::table('kerusakan', function (Blueprint $table) {
            if (Schema::hasColumn('kerusakan', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
