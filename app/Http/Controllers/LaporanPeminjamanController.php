<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Peminjaman;
use Carbon\Carbon;

class LaporanPeminjamanController extends Controller
{
    // ✅ Method khusus untuk mendapatkan NIB dengan benar
    private function getNIB($barang)
    {
        if (!$barang) {
            return '-';
        }

        // ✅ Cek semua kemungkinan field NIB
        $nib = $barang->nib 
            ?? $barang->NIB 
            ?? $barang->kode_barang 
            ?? $barang->no_inventaris 
            ?? $barang->kode_inventaris 
            ?? '-';

        // ✅ Jika masih '-', coba query langsung ke database
        if ($nib === '-' && !empty($barang->id_barang)) {
            try {
                $barangData = DB::table('barang')
                    ->where('id_barang', $barang->id_barang)
                    ->first();
                
                if ($barangData) {
                    $nib = $barangData->nib 
                        ?? $barangData->NIB 
                        ?? $barangData->kode_barang 
                        ?? $barangData->no_inventaris 
                        ?? $barangData->kode_inventaris 
                        ?? '-';
                }
            } catch (\Exception $e) {
                Log::error('Error getting NIB from DB: ' . $e->getMessage());
            }
        }

        return $nib;
    }

    // ✅ Method khusus untuk mendapatkan lokasi
    private function getLokasi($barang, $peminjaman = null)
    {
        if (!$barang) {
            return $peminjaman->unit_kerja ?? $peminjaman->bidang ?? '-';
        }

        $lokasi = $barang->lokasi 
            ?? $barang->ruangan 
            ?? $barang->pemegang 
            ?? $peminjaman->unit_kerja 
            ?? $peminjaman->bidang 
            ?? '-';

        return $lokasi;
    }

    // ✅ Method khusus untuk mendapatkan merk
    private function getMerk($barang)
    {
        if (!$barang) {
            return '-';
        }

        return $barang->merk 
            ?? $barang->nama_barang 
            ?? $barang->nama 
            ?? '-';
    }

    /**
     * View Laporan Peminjaman
     */
    public function index(Request $request)
    {
        try {
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun', date('Y'));
            $status = $request->input('status');

            // ✅ Generate dynamic tahun list
            $tahunList = $this->generateTahunList();

            // ✅ Query menggunakan Model dengan Eloquent + Accessor
            $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang.jenisBarang']);

            // Filter berdasarkan tahun
            if ($tahun) {
                $query->whereYear('tgl_pinjam', $tahun);
            }

            // Filter berdasarkan bulan
            if ($bulan) {
                $query->whereMonth('tgl_pinjam', $bulan);
            }

            // Filter berdasarkan status
            if ($status) {
                $query->where('status', $status);
            }

            $data = $query->orderBy('tgl_pinjam', 'desc')->get();

            // ✅ Tambahkan NIB, lokasi, merk ke setiap item
            foreach ($data as $item) {
                $item->nib_display = $this->getNIB($item->barang);
                $item->lokasi_display = $this->getLokasi($item->barang, $item);
                $item->merk_display = $this->getMerk($item->barang);
            }

            // Hitung statistik
            $stats = [
                'total' => $data->count(),
                'dipinjam' => $data->where('status', 'Dipinjam')->count(),
                'dikembalikan' => $data->where('status', 'Dikembalikan')->count(),
                'terlambat' => $data->filter(function($item) {
                    return $item->is_overdue;
                })->count()
            ];

            $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

            return view('laporan.peminjaman.index', compact('data', 'stats', 'bulan', 'tahun', 'status', 'namaBulan', 'tahunList'));

        } catch (\Exception $e) {
            Log::error('Error di LaporanPeminjamanController:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return redirect()->back()->with('error', 'Gagal memuat laporan: ' . $e->getMessage());
        }
    }

    /**
     * Export Peminjaman ke Excel
     */
    public function export(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun', date('Y'));
        $status = $request->input('status');

        $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang.jenisBarang']);

        if ($tahun) {
            $query->whereYear('tgl_pinjam', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tgl_pinjam', $bulan);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $data = $query->orderBy('tgl_pinjam', 'desc')->get();

        // ✅ Tambahkan NIB, lokasi, merk ke setiap item
        foreach ($data as $item) {
            $item->nib_display = $this->getNIB($item->barang);
            $item->lokasi_display = $this->getLokasi($item->barang, $item);
            $item->merk_display = $this->getMerk($item->barang);
        }

        // Buat Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set properties
        $spreadsheet->getProperties()
            ->setCreator('SIPPTI+')
            ->setTitle('Laporan Peminjaman')
            ->setSubject('Laporan Peminjaman Barang IT');

        // Header
        $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';
        $sheet->setCellValue('A1', 'LAPORAN PEMINJAMAN BARANG IT');
        $sheet->setCellValue('A2', 'BPS Provinsi Jawa Tengah');
        $sheet->setCellValue('A3', 'Periode: ' . $namaBulan . ' ' . $tahun);
        if ($status) {
            $sheet->setCellValue('A4', 'Status: ' . $status);
            $sheet->setCellValue('A5', 'Dicetak: ' . date('d/m/Y H:i:s'));
            $headerRow = 7;
        } else {
            $sheet->setCellValue('A4', 'Dicetak: ' . date('d/m/Y H:i:s'));
            $headerRow = 6;
        }

        // Merge cells untuk header
        $sheet->mergeCells('A1:L1');
        $sheet->mergeCells('A2:L2');
        $sheet->mergeCells('A3:L3');
        $sheet->mergeCells('A4:L4');
        if ($status) {
            $sheet->mergeCells('A5:L5');
        }

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:A' . ($headerRow - 1))->applyFromArray($headerStyle);

        // Column headers - TAMBAH KOLOM NIB
        $headers = [
            'No', 
            'ID Pinjam', 
            'Tanggal', 
            'NIP', 
            'Nama Peminjam', 
            'Unit Kerja', 
            'Nama Barang',
            'NIB', // ✅ TAMBAH KOLOM NIB
            'Lokasi', // ✅ TAMBAH KOLOM LOKASI
            'Keperluan',
            'Rencana Kembali', 
            'Tgl Kembali', 
            'Status'
        ];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $headerRow, $header);
            $col++;
        }

        // Style column headers
        $sheet->getStyle('A' . $headerRow . ':M' . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '3B82F6']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Data rows
        $row = $headerRow + 1;
        $no = 1;
        
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item->id_pinjam);
            $sheet->setCellValue('C' . $row, Carbon::parse($item->tgl_pinjam)->format('d/m/Y'));
            $sheet->setCellValue('D' . $row, $item->nip_lengkap);
            $sheet->setCellValue('E' . $row, $item->nama_lengkap);
            $sheet->setCellValue('F' . $row, $item->unit_kerja_lengkap);
            $sheet->setCellValue('G' . $row, $item->merk_display); // ✅ Gunakan merk_display
            $sheet->setCellValue('H' . $row, $item->nib_display); // ✅ Gunakan nib_display
            $sheet->setCellValue('I' . $row, $item->lokasi_display); // ✅ Gunakan lokasi_display
            $sheet->setCellValue('J' . $row, $item->keperluan);
            $sheet->setCellValue('K' . $row, $item->tgl_rencana_kembali ? Carbon::parse($item->tgl_rencana_kembali)->format('d/m/Y') : '-');
            $sheet->setCellValue('L' . $row, $item->tgl_kembali_aktual ? Carbon::parse($item->tgl_kembali_aktual)->format('d/m/Y') : '-');
            $sheet->setCellValue('M' . $row, $item->status);

            // Warna background untuk terlambat
            if ($item->is_overdue) {
                $sheet->getStyle('A' . $row . ':M' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FEE2E2']
                    ]
                ]);
            } elseif ($no % 2 == 0) {
                $sheet->getStyle('A' . $row . ':M' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F9FAFB']
                    ]
                ]);
            }
            
            $row++;
        }

        // Apply borders
        $sheet->getStyle('A' . $headerRow . ':M' . ($row - 1))->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        // Auto-size columns
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Generate filename
        $filename = 'Laporan_Peminjaman_' . $tahun . '_' . ($bulan ?? 'All') . ($status ? '_' . $status : '') . '_' . date('YmdHis') . '.xlsx';

        // Create writer
        $writer = new Xlsx($spreadsheet);
        
        // Set headers untuk download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Download PDF (Sama seperti unduh di peminjaman)
     */
    public function pdf(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun', date('Y'));
        $status = $request->input('status');

        $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang.jenisBarang']);

        if ($tahun) {
            $query->whereYear('tgl_pinjam', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tgl_pinjam', $bulan);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $data = $query->orderBy('tgl_pinjam', 'desc')->get();

        // ✅ Tambahkan NIB, lokasi, merk ke setiap item
        foreach ($data as $item) {
            $item->nib_display = $this->getNIB($item->barang);
            $item->lokasi_display = $this->getLokasi($item->barang, $item);
            $item->merk_display = $this->getMerk($item->barang);
        }

        // Statistik
        $stats = [
            'total' => $data->count(),
            'dipinjam' => $data->where('status', 'Dipinjam')->count(),
            'dikembalikan' => $data->where('status', 'Dikembalikan')->count(),
            'terlambat' => $data->filter(function($item) {
                return $item->is_overdue;
            })->count()
        ];

        $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

        // ✅ Menggunakan view yang sama dengan cetak
        $pdf = Pdf::loadView('laporan.peminjaman.pdf', compact('data', 'stats', 'bulan', 'tahun', 'status', 'namaBulan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Peminjaman_' . $tahun . '_' . ($bulan ?? 'All') . '.pdf');
    }

    /**
     * Cetak Peminjaman (dengan tombol print)
     */
    public function cetak(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun', date('Y'));
        $status = $request->input('status');

        $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang.jenisBarang']);

        if ($tahun) {
            $query->whereYear('tgl_pinjam', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tgl_pinjam', $bulan);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $data = $query->orderBy('tgl_pinjam', 'desc')->get();

        // ✅ Tambahkan NIB, lokasi, merk ke setiap item
        foreach ($data as $item) {
            $item->nib_display = $this->getNIB($item->barang);
            $item->lokasi_display = $this->getLokasi($item->barang, $item);
            $item->merk_display = $this->getMerk($item->barang);
        }

        // Statistik
        $stats = [
            'total' => $data->count(),
            'dipinjam' => $data->where('status', 'Dipinjam')->count(),
            'dikembalikan' => $data->where('status', 'Dikembalikan')->count(),
            'terlambat' => $data->filter(function($item) {
                return $item->is_overdue;
            })->count()
        ];

        $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

        // ✅ View cetak dengan tombol print
        return view('laporan.peminjaman.cetak', compact('data', 'stats', 'bulan', 'tahun', 'status', 'namaBulan'));
    }

    /**
     * Helper: Generate dynamic tahun list
     */
    private function generateTahunList()
    {
        $currentYear = (int) date('Y');
        
        // Ambil tahun paling awal dari data peminjaman
        $earliestYear = Peminjaman::min(DB::raw('YEAR(tgl_pinjam)'));
        $earliestYear = $earliestYear ? (int) $earliestYear : $currentYear;
        
        // Generate list dari tahun paling awal sampai tahun sekarang
        $tahunList = [];
        for ($y = $currentYear; $y >= $earliestYear; $y--) {
            $tahunList[] = $y;
        }
        
        return $tahunList;
    }

    /**
     * Helper: Get nama bulan
     */
    private function getNamaBulan($bulan)
    {
        $namaBulan = [
            '01' => 'Januari', '1' => 'Januari',
            '02' => 'Februari', '2' => 'Februari',
            '03' => 'Maret', '3' => 'Maret',
            '04' => 'April', '4' => 'April',
            '05' => 'Mei', '5' => 'Mei',
            '06' => 'Juni', '6' => 'Juni',
            '07' => 'Juli', '7' => 'Juli',
            '08' => 'Agustus', '8' => 'Agustus',
            '09' => 'September', '9' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        return $namaBulan[$bulan] ?? 'Unknown';
    }
}