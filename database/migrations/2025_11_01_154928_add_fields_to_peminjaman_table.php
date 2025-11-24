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
        Schema::table('peminjaman', function (Blueprint $table) {
            // ✅ Cek dan tambah field jika belum ada
            if (!Schema::hasColumn('peminjaman', 'nama')) {
                $table->string('nama', 255)->nullable()->after('nip');
            }
            
            if (!Schema::hasColumn('peminjaman', 'unit_kerja')) {
                $table->string('unit_kerja', 255)->nullable()->after('nama');
            }
            
            if (!Schema::hasColumn('peminjaman', 'bidang')) {
                $table->string('bidang', 255)->nullable()->after('unit_kerja');
            }
            
            if (!Schema::hasColumn('peminjaman', 'tgl_kembali_aktual')) {
                $table->date('tgl_kembali_aktual')->nullable()->after('tgl_rencana_kembali');
            }
            
            // ✅ Update created_at & updated_at jika belum ada
            if (!Schema::hasColumn('peminjaman', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['nama', 'unit_kerja', 'bidang', 'tgl_kembali_aktual']);
        });
    }
};