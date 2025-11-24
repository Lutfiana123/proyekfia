<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HashPegawaiPasswords extends Command
{
    protected $signature = 'pegawai:hash-passwords';
    protected $description = 'Hash semua password di tabel Dashpegawai yang masih plain text';

    public function handle()
    {
        $pegawai = DB::table('Dashpegawai')->get();

        foreach ($pegawai as $p) {
            // cek kalau password belum bcrypt (biasanya bcrypt diawali dengan $2y$)
            if (!preg_match('/^\$2y\$/', $p->password)) {
                DB::table('Dashpegawai') // ganti dengan nama model atau tabel yang benar
                    ->where('id', $p->id) // sesuaikan primary key kamu
                    ->update([
                        'password' => Hash::make($p->password)
                    ]);
                $this->info("Password pegawai ID {$p->id} sudah di-hash.");
            }
        }

        $this->info("Semua password lama di tabel Dashpegawai sudah diubah ke bcrypt.");
        return 0;
    }
}
