<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek apakah tabel sudah ada
        if (!Schema::hasTable('gangguan')) {
            // Buat tabel baru
            Schema::create('gangguan', function (Blueprint $table) {
                $table->string('id_gangguan', 50)->primary();
                $table->string('nip', 50);
                $table->string('nama', 100);
                $table->string('unit_kerja', 150);
                $table->enum('jenis_laporan', ['gangguan_jaringan', 'setting_jaringan', 'gangguan_perangkat']);
                $table->date('tanggal_lapor');
                $table->date('tanggal_selesai')->nullable();
                $table->enum('status', ['Pending', 'Proses', 'Dalam Proses', 'Selesai', 'Ditolak'])->default('Pending');
                $table->enum('prioritas', ['Normal', 'Tinggi', 'Urgent'])->default('Normal');
                
                // Kolom untuk gangguan jaringan
                $table->text('deskripsi_gangguan')->nullable();
                $table->string('pilih_perangkat', 50)->nullable();
                
                // Kolom untuk setting jaringan
                $table->text('deskripsi_setting')->nullable();
                $table->string('lokasi_setting', 100)->nullable();
                $table->integer('jumlah_perangkat')->nullable();
                $table->date('tanggal_penggunaan')->nullable();
                $table->date('tanggal_permintaan')->nullable();
                
                // Kolom untuk gangguan perangkat
                $table->text('deskripsi_perangkat')->nullable();
                
                // Kolom relasi
                $table->unsignedBigInteger('id_jenis_barang')->nullable();
                $table->unsignedBigInteger('id_barang')->nullable();
                
                // Kolom admin
                $table->string('file_lampiran', 255)->nullable();
                $table->text('catatan_admin')->nullable();
                $table->text('solusi')->nullable();
                
                $table->timestamps();
            });
        } else {
            // Tambahkan kolom yang kurang jika tabel sudah ada
            Schema::table('gangguan', function (Blueprint $table) {
                if (!Schema::hasColumn('gangguan', 'deskripsi_gangguan')) {
                    $table->text('deskripsi_gangguan')->nullable()->after('prioritas');
                }
                if (!Schema::hasColumn('gangguan', 'pilih_perangkat')) {
                    $table->string('pilih_perangkat', 50)->nullable()->after('deskripsi_gangguan');
                }
                if (!Schema::hasColumn('gangguan', 'deskripsi_setting')) {
                    $table->text('deskripsi_setting')->nullable()->after('pilih_perangkat');
                }
                if (!Schema::hasColumn('gangguan', 'lokasi_setting')) {
                    $table->string('lokasi_setting', 100)->nullable()->after('deskripsi_setting');
                }
                if (!Schema::hasColumn('gangguan', 'jumlah_perangkat')) {
                    $table->integer('jumlah_perangkat')->nullable()->after('lokasi_setting');
                }
                if (!Schema::hasColumn('gangguan', 'tanggal_penggunaan')) {
                    $table->date('tanggal_penggunaan')->nullable()->after('jumlah_perangkat');
                }
                if (!Schema::hasColumn('gangguan', 'tanggal_permintaan')) {
                    $table->date('tanggal_permintaan')->nullable()->after('tanggal_penggunaan');
                }
                if (!Schema::hasColumn('gangguan', 'deskripsi_perangkat')) {
                    $table->text('deskripsi_perangkat')->nullable()->after('tanggal_permintaan');
                }
                if (!Schema::hasColumn('gangguan', 'prioritas')) {
                    $table->enum('prioritas', ['Normal', 'Tinggi', 'Urgent'])->default('Normal')->after('status');
                }
                if (!Schema::hasColumn('gangguan', 'solusi')) {
                    $table->text('solusi')->nullable()->after('catatan_admin');
                }
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('gangguan');
    }
};