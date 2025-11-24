<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLokasiRuanganToGangguanTable extends Migration
{
    public function up()
    {
        Schema::table('gangguan', function (Blueprint $table) {
            // Kolom untuk gangguan jaringan & perangkat
            $table->string('lokasi_ruangan')->nullable()->after('id_barang');
            
            // Kolom untuk setting jaringan
            $table->string('lokasi_setting')->nullable()->after('lokasi_ruangan');
            $table->integer('jumlah_perangkat')->nullable()->after('lokasi_setting');
            $table->date('tanggal_penggunaan')->nullable()->after('jumlah_perangkat');
            $table->date('tanggal_permintaan')->nullable()->after('tanggal_penggunaan');
            
            // Kolom deskripsi berdasarkan jenis
            $table->text('deskripsi_gangguan')->nullable()->change();
            $table->text('deskripsi_setting')->nullable()->after('deskripsi_gangguan');
            $table->text('deskripsi_perangkat')->nullable()->after('deskripsi_setting');
        });
    }

    public function down()
    {
        Schema::table('gangguan', function (Blueprint $table) {
            $table->dropColumn([
                'lokasi_ruangan',
                'lokasi_setting', 
                'jumlah_perangkat',
                'tanggal_penggunaan',
                'tanggal_permintaan',
                'deskripsi_setting',
                'deskripsi_perangkat'
            ]);
        });
    }
}