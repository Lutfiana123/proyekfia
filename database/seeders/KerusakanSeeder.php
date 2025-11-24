<?php

namespace Database\Seeders;

use App\Models\Kerusakan;
use App\Models\JenisBarang;
use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class KerusakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada data jenis_barang dan pegawai terlebih dahulu
        $jenisBarangs = JenisBarang::all();
        $pegawais = Pegawai::all();

        if ($jenisBarangs->isEmpty() || $pegawais->isEmpty()) {
            $this->command->warn('Pastikan tabel jenis_barang dan pegawai sudah memiliki data sebelum menjalankan seeder ini.');
            return;
        }

        $kerusakanData = [
            [
                'id_rusak' => 'RSK001',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Ahmad Teknisi',
                'tanggal_lapor' => Carbon::now()->subDays(10),
                'deskripsi_rusak' => 'Komputer tidak dapat menyala, kemungkinan kerusakan pada power supply. Sudah dicoba beberapa kali tetap tidak bisa hidup.',
                'petugas_kembali' => null,
                'petugas_perbaikan' => null,
                'level' => 'sedang',
                'penanganan' => null,
                'status' => 'pending',
            ],
            [
                'id_rusak' => 'RSK002',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Budi Maintenance',
                'tanggal_lapor' => Carbon::now()->subDays(8),
                'deskripsi_rusak' => 'Printer tidak bisa mencetak dengan baik, hasil cetakan bergaris dan buram. Cartridge sudah diganti tetapi masih bermasalah.',
                'petugas_kembali' => 'Candra Teknik',
                'petugas_perbaikan' => 'Dedi Repair',
                'level' => 'ringan',
                'penanganan' => 'Pembersihan head printer dan kalibrasi ulang. Pergantian roller printer.',
                'status' => 'dalam_perbaikan',
            ],
            [
                'id_rusak' => 'RSK003',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Eka Administrator',
                'tanggal_lapor' => Carbon::now()->subDays(5),
                'deskripsi_rusak' => 'Monitor LCD berkedip-kedip dan kadang mati sendiri. Masalah muncul sejak seminggu yang lalu.',
                'petugas_kembali' => 'Fajar Service',
                'petugas_perbaikan' => 'Galih Electronics',
                'level' => 'berat',
                'penanganan' => 'Penggantian inverter LCD dan pembersihan internal komponen. Monitor sudah normal kembali.',
                'status' => 'selesai',
            ],
            [
                'id_rusak' => 'RSK004',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Hadi Support',
                'tanggal_lapor' => Carbon::now()->subDays(3),
                'deskripsi_rusak' => 'Mouse wireless tidak responsif, cursor bergerak tidak normal dan sering macet saat digunakan.',
                'petugas_kembali' => null,
                'petugas_perbaikan' => null,
                'level' => 'ringan',
                'penanganan' => null,
                'status' => 'pending',
            ],
            [
                'id_rusak' => 'RSK005',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Indra IT',
                'tanggal_lapor' => Carbon::now()->subDays(15),
                'deskripsi_rusak' => 'Laptop tidak bisa charging, adaptor sudah diganti namun tetap tidak bisa mengisi daya baterai.',
                'petugas_kembali' => 'Joko Repair',
                'petugas_perbaikan' => 'Kevin Service',
                'level' => 'berat',
                'penanganan' => 'Setelah pengecekan, kerusakan pada port charging dan IC charging. Komponen sudah tidak tersedia di pasaran.',
                'status' => 'tidak_dapat_diperbaiki',
            ],
            [
                'id_rusak' => 'RSK006',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Lina Technical',
                'tanggal_lapor' => Carbon::now()->subDays(2),
                'deskripsi_rusak' => 'Keyboard beberapa tombol tidak berfungsi, terutama huruf A, S, dan Enter. Sudah dibersihkan tetapi masih bermasalah.',
                'petugas_kembali' => null,
                'petugas_perbaikan' => 'Maya Service',
                'level' => 'sedang',
                'penanganan' => 'Sedang dalam proses pembongkaran untuk pengecekan switch keyboard yang rusak.',
                'status' => 'dalam_perbaikan',
            ],
            [
                'id_rusak' => 'RSK007',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Nina Hardware',
                'tanggal_lapor' => Carbon::now()->subDays(1),
                'deskripsi_rusak' => 'Speaker aktif suara pecah dan bass tidak keluar dengan baik. Volume tinggi menghasilkan suara yang terdistorsi.',
                'petugas_kembali' => null,
                'petugas_perbaikan' => null,
                'level' => 'ringan',
                'penanganan' => null,
                'status' => 'pending',
            ],
            [
                'id_rusak' => 'RSK008',
                'id_barang' => $jenisBarangs->random()->id,
                'nip' => $pegawais->random()->nip,
                'petugas_penerima' => 'Omar Technician',
                'tanggal_lapor' => Carbon::now()->subDays(12),
                'deskripsi_rusak' => 'Scanner tidak dapat mendeteksi dokumen, lampu scanner menyala namun tidak ada hasil scan yang muncul di komputer.',
                'petugas_kembali' => 'Pandu Fix',
                'petugas_perbaikan' => 'Qori Service',
                'level' => 'sedang',
                'penanganan' => 'Pergantian sensor CCD scanner dan kalibrasi ulang. Scanner sudah berfungsi normal.',
                'status' => 'selesai',
            ]
        ];

        foreach ($kerusakanData as $data) {
            Kerusakan::create($data);
        }

        $this->command->info('Kerusakan seeder completed successfully!');
    }
}