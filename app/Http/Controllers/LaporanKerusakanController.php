<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Models\Kerusakan;

class LaporanKerusakanController extends Controller
{
    /**
     * ✅ VIEW LAPORAN KERUSAKAN - Terintegrasi dengan Data Input User
     */
    public function index(Request $request)
    {
        try {
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun', date('Y'));
            $status = $request->input('status');

            Log::info('Laporan Kerusakan - Parameters:', compact('bulan', 'tahun', 'status'));

            // Query menggunakan Eloquent dengan relasi yang benar
            $query = Kerusakan::with(['pegawai', 'barang' => function($q) {
                // Load semua kolom untuk memastikan NIB ter-load
                $q->select('*');
            }, 'barang.jenisBarang', 'jenisBarang'])
                ->filterByPeriod($bulan, $tahun)
                ->filterByStatus($status)
                ->orderBy('tgl_lapor', 'desc');

            $data = $query->get();
            
            // Debug NIB untuk memastikan data ter-load
            if (config('app.debug') && $data->count() > 0) {
                $firstItem = $data->first();
                Log::info('Debug NIB:', [
                    'id_barang' => $firstItem->id_barang,
                    'barang_exists' => isset($firstItem->barang),
                    'NIB_uppercase' => $firstItem->barang->NIB ?? 'null',
                    'nib_lowercase' => $firstItem->barang->nib ?? 'null',
                    'nib_barang_accessor' => $firstItem->nib_barang,
                    'all_attributes' => $firstItem->barang ? $firstItem->barang->getAttributes() : []
                ]);
            }

            // Statistik
            $stats = [
                'total' => $data->count(),
                'pending' => $data->where('status', 'diajukan')->count(),
                'proses' => $data->where('status', 'proses_perbaikan')->count(),
                'selesai' => $data->where('status', 'selesai')->count(),
            ];

            // Statistik per level
            $levelStats = [
                'ringan' => $data->where('level', 'ringan')->count(),
                'sedang' => $data->where('level', 'sedang')->count(),
                'berat' => $data->where('level', 'berat')->count(),
            ];

            $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

            return view('laporan.kerusakan.index', compact('data', 'stats', 'levelStats', 'bulan', 'tahun', 'status', 'namaBulan'));

        } catch (\Exception $e) {
            Log::error('Error di Laporan Kerusakan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Gagal memuat laporan: ' . $e->getMessage());
        }
    }

    /**
     * ✅ EXPORT EXCEL - Kolom Lengkap & Rapi
     */
    public function exportExcel(Request $request)
    {
        try {
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun', date('Y'));
            $status = $request->input('status');

            $data = Kerusakan::with(['pegawai', 'barang.jenisBarang', 'jenisBarang'])
                ->filterByPeriod($bulan, $tahun)
                ->filterByStatus($status)
                ->orderBy('tgl_lapor', 'desc')
                ->get();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Properties
            $spreadsheet->getProperties()
                ->setCreator('SIPPTI+')
                ->setTitle('Laporan Kerusakan')
                ->setSubject('Laporan Kerusakan Peralatan IT');

            $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';
            
            // Header laporan
            $sheet->setCellValue('A1', 'LAPORAN KERUSAKAN PERALATAN IT');
            $sheet->setCellValue('A2', 'BPS Provinsi Jawa Tengah');
            $sheet->setCellValue('A3', 'Periode: ' . $namaBulan . ' ' . $tahun);
            
            $currentRow = 4;
            if ($status) {
                $sheet->setCellValue('A4', 'Status: ' . $this->formatStatus($status));
                $currentRow = 5;
            }
            
            $sheet->setCellValue('A' . $currentRow, 'Dicetak: ' . date('d/m/Y H:i:s'));
            $headerRow = $currentRow + 2;

            // Merge cells untuk header
            $lastCol = 'P';
            for ($i = 1; $i < $headerRow; $i++) {
                $sheet->mergeCells("A{$i}:{$lastCol}{$i}");
            }

            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ];
            $sheet->getStyle('A1:A' . ($headerRow - 1))->applyFromArray($headerStyle);

            // Column headers
            $headers = [
                'No', 
                'ID Rusak',
                'Tanggal Lapor',
                'Jam',
                'NIP', 
                'Nama Pegawai',
                'Unit Kerja',
                'ID Barang',
                'NIB',
                'Jenis Barang',
                'Nama Barang',
                'Lokasi',
                'Deskripsi Kerusakan',
                'Level',
                'Status',
                'Lama Perbaikan'
            ];
            
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . $headerRow, $header);
                $col++;
            }

            // Style column headers
            $sheet->getStyle('A' . $headerRow . ':P' . $headerRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DC2626']
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            // Data rows
            $row = $headerRow + 1;
            $no = 1;
            
            foreach ($data as $item) {
                $tglLapor = \Carbon\Carbon::parse($item->tgl_lapor);
                
                // Hitung lama perbaikan
                $lamaPerbaikan = '-';
                if ($item->tgl_kembali) {
                    $tglKembali = \Carbon\Carbon::parse($item->tgl_kembali);
                    $lamaPerbaikan = $tglLapor->diffInDays($tglKembali) . ' hari';
                }
                
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $item->id_rusak);
                $sheet->setCellValue('C' . $row, $tglLapor->format('d/m/Y'));
                $sheet->setCellValue('D' . $row, $tglLapor->format('H:i'));
                $sheet->setCellValue('E' . $row, $item->nip ?? '-');
                $sheet->setCellValue('F' . $row, $item->nama_pegawai);
                $sheet->setCellValue('G' . $row, $item->bidang ?? '-');
                $sheet->setCellValue('H' . $row, $item->id_barang ?? '-');
                $sheet->setCellValue('I' . $row, $item->nib_barang);
                $sheet->setCellValue('J' . $row, $item->jenis_barang_nama);
                $sheet->setCellValue('K' . $row, $item->nama_barang);
                $sheet->setCellValue('L' . $row, $item->lokasi_barang);
                $sheet->setCellValue('M' . $row, $item->deskripsi_rusak ?? '-');
                $sheet->setCellValue('N' . $row, $item->level ? ucfirst($item->level) : '-');
                $sheet->setCellValue('O' . $row, $this->formatStatus($item->status));
                $sheet->setCellValue('P' . $row, $lamaPerbaikan);

                // Zebra striping
                if ($no % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':P' . $row)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F5F5F5']
                        ]
                    ]);
                }
                
                // Wrap text untuk deskripsi
                $sheet->getStyle('M' . $row)->getAlignment()->setWrapText(true);
                
                $row++;
            }

            // Borders
            $sheet->getStyle('A' . $headerRow . ':P' . ($row - 1))->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            // Auto-size columns
            foreach (range('A', 'P') as $col) {
                if ($col === 'M') {
                    $sheet->getColumnDimension($col)->setWidth(40);
                } else {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            }

            // Summary
            $row += 2;
            $sheet->setCellValue('A' . $row, 'RINGKASAN');
            $sheet->mergeCells('A' . $row . ':P' . $row);
            $sheet->getStyle('A' . $row)->applyFromArray([
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $row++;
            $sheet->setCellValue('A' . $row, 'Total Laporan: ' . $data->count());
            $sheet->setCellValue('E' . $row, 'Diajukan: ' . $data->where('status', 'diajukan')->count());
            $sheet->setCellValue('I' . $row, 'Proses: ' . $data->where('status', 'proses_perbaikan')->count());
            $sheet->setCellValue('M' . $row, 'Selesai: ' . $data->where('status', 'selesai')->count());
            
            $sheet->getStyle('A' . $row . ':P' . $row)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FEE2E2']
                ]
            ]);

            // Filename
            $filename = 'Laporan_Kerusakan_' . $tahun . '_' . ($bulan ?? 'All') . ($status ? '_' . $status : '') . '_' . date('YmdHis') . '.xlsx';

            // Output
            $writer = new Xlsx($spreadsheet);
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;

        } catch (\Exception $e) {
            Log::error('Error Export Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }

    /**
     * ✅ DOWNLOAD PDF - Sama dengan unduh.blade.php (1 Halaman)
     */
    public function downloadPDF(Request $request)
    {
        try {
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun', date('Y'));
            $status = $request->input('status');

            $data = Kerusakan::with(['pegawai', 'barang.jenisBarang', 'jenisBarang'])
                ->filterByPeriod($bulan, $tahun)
                ->filterByStatus($status)
                ->orderBy('tgl_lapor', 'desc')
                ->get();

            $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

            // Gunakan view yang SAMA dengan unduh.blade.php di folder kerusakan
            $pdf = Pdf::loadView('laporan.kerusakan.pdf', compact('data', 'namaBulan', 'tahun', 'status'));
            $pdf->setPaper('A4', 'portrait');

            $filename = 'Laporan_Kerusakan_' . $tahun . '_' . ($bulan ?? 'All') . '.pdf';

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error PDF Download: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal download PDF: ' . $e->getMessage());
        }
    }

    /**
     * ✅ CETAK LAPORAN - Sama dengan report.blade.php tapi dengan tombol print
     */
    public function cetak(Request $request)
    {
        try {
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun', date('Y'));
            $status = $request->input('status');

            $data = Kerusakan::with(['pegawai', 'barang.jenisBarang', 'jenisBarang'])
                ->filterByPeriod($bulan, $tahun)
                ->filterByStatus($status)
                ->orderBy('tgl_lapor', 'desc')
                ->get();

            $namaBulan = $bulan ? $this->getNamaBulan($bulan) : 'Semua Bulan';

            // View untuk print dengan tombol cetak
            return view('laporan.kerusakan.cetak', compact('data', 'namaBulan', 'tahun', 'status'));

        } catch (\Exception $e) {
            Log::error('Error Cetak: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal cetak laporan: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Format status label
     */
    private function formatStatus($status)
    {
        $statusMap = [
            'diajukan' => 'Diajukan',
            'proses_perbaikan' => 'Proses Perbaikan',
            'selesai' => 'Selesai',
        ];

        return $statusMap[strtolower($status)] ?? ucwords(str_replace('_', ' ', $status));
    }

    /**
     * Helper: Get nama bulan Indonesia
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