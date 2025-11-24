<?php

namespace Database\Seeders;

use App\Models\JenisBarang;
use Illuminate\Database\Seeder;

class JenisBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisBarangs = [
            [
                'id' => 'BRG001',
                'nama_barang' => 'Laptop ASUS VivoBook',
                'merk' => 'ASUS',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Intel Core i5, RAM 8GB, SSD 256GB, Windows 11',
                'harga' => 7500000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG002',
                'nama_barang' => 'Printer Canon PIXMA',
                'merk' => 'Canon',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Printer Inkjet All-in-One, Print/Scan/Copy, WiFi',
                'harga' => 1200000.00,
                'tahun_beli' => 2022,
                'kondisi' => 'rusak_ringan',
                'status' => 'maintenance'
            ],
            [
                'id' => 'BRG003',
                'nama_barang' => 'Monitor Samsung LED',
                'merk' => 'Samsung',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'LED Monitor 24 inch, Full HD 1920x1080, HDMI/VGA',
                'harga' => 2000000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG004',
                'nama_barang' => 'Meja Kantor Kayu',
                'merk' => 'Furniture Indo',
                'kategori' => 'Furniture',
                'spesifikasi' => 'Meja kerja kayu jati, ukuran 120x60x75cm, dengan laci',
                'harga' => 1500000.00,
                'tahun_beli' => 2021,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG005',
                'nama_barang' => 'Kursi Kantor Ergonomis',
                'merk' => 'Herman Miller',
                'kategori' => 'Furniture',
                'spesifikasi' => 'Kursi kantor dengan sandaran punggung, adjustable height',
                'harga' => 2500000.00,
                'tahun_beli' => 2022,
                'kondisi' => 'baik',
                'status' => 'dipinjam'
            ],
            [
                'id' => 'BRG006',
                'nama_barang' => 'Komputer Desktop HP',
                'merk' => 'HP',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Intel Core i7, RAM 16GB, HDD 1TB, Windows 10 Pro',
                'harga' => 8000000.00,
                'tahun_beli' => 2020,
                'kondisi' => 'rusak_berat',
                'status' => 'maintenance'
            ],
            [
                'id' => 'BRG007',
                'nama_barang' => 'Proyektor Epson',
                'merk' => 'Epson',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'LCD Projector 3000 lumens, HDMI/VGA/USB',
                'harga' => 5000000.00,
                'tahun_beli' => 2021,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG008',
                'nama_barang' => 'Scanner Fujitsu',
                'merk' => 'Fujitsu',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Document Scanner, Auto feed, 600 DPI, USB 3.0',
                'harga' => 3000000.00,
                'tahun_beli' => 2022,
                'kondisi' => 'rusak_ringan',
                'status' => 'maintenance'
            ],
            [
                'id' => 'BRG009',
                'nama_barang' => 'AC Split LG',
                'merk' => 'LG',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Air Conditioner 1 PK, Inverter, Remote Control',
                'harga' => 4500000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG010',
                'nama_barang' => 'UPS APC',
                'merk' => 'APC',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Uninterruptible Power Supply 1000VA, Battery Backup',
                'harga' => 1800000.00,
                'tahun_beli' => 2022,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG011',
                'nama_barang' => 'Lemari Arsip Besi',
                'merk' => 'Brother Steel',
                'kategori' => 'Furniture',
                'spesifikasi' => 'Lemari arsip 4 laci, bahan besi, kunci ganda',
                'harga' => 2200000.00,
                'tahun_beli' => 2021,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG012',
                'nama_barang' => 'Kamera CCTV Hikvision',
                'merk' => 'Hikvision',
                'kategori' => 'Keamanan',
                'spesifikasi' => 'IP Camera 2MP, Night Vision, Motion Detection',
                'harga' => 800000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG013',
                'nama_barang' => 'Mouse Logitech Wireless',
                'merk' => 'Logitech',
                'kategori' => 'Aksesoris',
                'spesifikasi' => 'Wireless Mouse, Optical Sensor, USB Receiver',
                'harga' => 250000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'rusak_ringan',
                'status' => 'maintenance'
            ],
            [
                'id' => 'BRG014',
                'nama_barang' => 'Keyboard Mechanical',
                'merk' => 'Corsair',
                'kategori' => 'Aksesoris',
                'spesifikasi' => 'Mechanical Keyboard, RGB Backlight, Cherry MX Switch',
                'harga' => 1500000.00,
                'tahun_beli' => 2022,
                'kondisi' => 'baik',
                'status' => 'aktif'
            ],
            [
                'id' => 'BRG015',
                'nama_barang' => 'Speaker Bluetooth JBL',
                'merk' => 'JBL',
                'kategori' => 'Elektronik',
                'spesifikasi' => 'Portable Bluetooth Speaker, Waterproof, 12 hours battery',
                'harga' => 500000.00,
                'tahun_beli' => 2023,
                'kondisi' => 'hilang',
                'status' => 'non_aktif'
            ]
        ];

        foreach ($jenisBarangs as $barang) {
            JenisBarang::create($barang);
        }

        $this->command->info('JenisBarang seeder completed successfully!');
    }
}