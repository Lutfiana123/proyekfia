<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek apakah tabel sudah ada
        if (Schema::hasTable('users')) {
            // Jika sudah ada, hapus dulu
            Schema::dropIfExists('users');
        }

        // Buat tabel users baru
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 100)->unique();
            $table->string('password');
            $table->string('nama', 255);
            $table->string('email', 255)->unique();
            $table->string('nip', 50)->nullable();
            $table->string('bidang', 255)->nullable();
            $table->enum('level', ['admin', 'user'])->default('user');
            $table->rememberToken();
            $table->timestamps();
            
            // Index untuk performa
            $table->index('username');
            $table->index('email');
            $table->index('level');
        });

        // Insert akun admin default
        DB::table('users')->insert([
            [
                'username' => 'yuli.admin',
                'password' => Hash::make('admin'),
                'nama' => 'Yuli Administrator',
                'email' => 'yuli.admin@bps.go.id',
                'nip' => '197003241994121001',
                'bidang' => 'BPS Jawa Tengah',
                'level' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama' => 'Super Admin',
                'email' => 'admin@bps.go.id',
                'nip' => '196803171989031002',
                'bidang' => 'BPS Jawa Tengah',
                'level' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'operator',
                'password' => Hash::make('operator123'),
                'nama' => 'Operator TI',
                'email' => 'operator@bps.go.id',
                'nip' => '197204152000121001',
                'bidang' => 'BPS Jawa Tengah',
                'level' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};