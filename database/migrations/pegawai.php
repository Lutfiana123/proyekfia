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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id(); // Primary key auto increment, dipakai Laravel Auth
            $table->string('nip')->unique(); // Nomor Induk Pegawai
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('golongan')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_pegawai', ['aktif', 'non_aktif', 'pensiun', 'mutasi'])->default('aktif');

            // ✅ kolom untuk autentikasi Laravel
            $table->string('username')->unique();
            $table->string('password');
            $table->rememberToken(); // supaya Auth::attempt + remember me jalan

            $table->timestamps();

            // Indexes tambahan
            $table->index('unit_kerja');
            $table->index('status_pegawai');
            $table->index('jabatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
