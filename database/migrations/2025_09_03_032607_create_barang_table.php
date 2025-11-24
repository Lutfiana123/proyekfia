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
        if (!Schema::hasTable('barang')) {
            Schema::create('barang', function (Blueprint $table) {
                $table->bigIncrements('id_barang');
                $table->string('id_jenis'); // relasi ke jenis_barang
                $table->string('nama_barang');
                $table->string('merk')->nullable();
                $table->text('spesifikasi')->nullable();
                $table->decimal('harga', 15, 2)->nullable();
                $table->year('tahun_beli')->nullable();
                $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamps();

                // foreign key ke jenis_barang
                $table->foreign('id_jenis')
                      ->references('id')
                      ->on('jenis_barang')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
