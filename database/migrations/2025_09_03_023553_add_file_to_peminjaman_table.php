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
        Schema::table('pinjam_kembali', function (Blueprint $table) {
            if (!Schema::hasColumn('pinjam_kembali', 'file')) {
                $table->string('file')->nullable()->after('keperluan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjam_kembali', function (Blueprint $table) {
            if (Schema::hasColumn('pinjam_kembali', 'file')) {
                $table->dropColumn('file');
            }
        });
    }
};
