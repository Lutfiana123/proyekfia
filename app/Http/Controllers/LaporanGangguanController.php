<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanGangguanController extends Controller
{
    /**
     * Display laporan gangguan dengan filter
     */
    public function index(Request $request)
    {
        try {
            // Ambil parameter filter
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $jenis_laporan = $request->get('jenis_laporan', '');
            $status = $request->get('status', '');

            // Query data
            $query = Gangguan::with(['barang', 'jenisBarang'])
                ->orderBy('tanggal_lapor', 'DESC');

            // Filter berdasarkan periode
            if ($bulan && $bulan != 'all') {
                $query->whereMonth('tanggal_lapor', $bulan);
            }
            if ($tahun && $tahun != 'all') {
                $query->whereYear('tanggal_lapor', $tahun);
            }

            // Filter berdasarkan jenis laporan
            if ($jenis_laporan && $jenis_laporan != 'all') {
                $query->where('jenis_laporan', $jenis_laporan);
            }

            // Filter berdasarkan status (CASE-INSENSITIVE)
            if ($status && $status != 'all') {
                $query->whereRaw('LOWER(TRIM(status)) = ?', [strtolower(trim($status))]);
            }

            $data = $query->get();

            // ✅ FIXED: Hitung statistik dengan CASE-INSENSITIVE
            $stats = [
                'total' => $data->count(),
                'diajukan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'diajukan';
                })->count(),
                'proses_perbaikan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'proses_perbaikan';
                })->count(),
                'selesai' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'selesai';
                })->count(),
            ];

            // Alias untuk backward compatibility
            $stats['pending'] = $stats['diajukan'];
            $stats['proses'] = $stats['proses_perbaikan'];

            // Statistik per jenis
            $jenisStats = [
                'gangguan_jaringan' => $data->where('jenis_laporan', 'gangguan_jaringan')->count(),
                'setting_jaringan' => $data->where('jenis_laporan', 'setting_jaringan')->count(),
                'gangguan_perangkat' => $data->where('jenis_laporan', 'gangguan_perangkat')->count(),
            ];

            // Nama bulan Indonesia
            $namaBulanIndo = [
                '' => 'Semua Bulan',
                'all' => 'Semua Bulan',
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
                '4' => 'April', '5' => 'Mei', '6' => 'Juni',
                '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
            ];
            
            $namaBulan = $namaBulanIndo[$bulan] ?? 'Semua Bulan';

            // Tahun options
            $tahunOptions = range(date('Y') - 2, date('Y') + 1);

            Log::info('Laporan gangguan loaded', [
                'total' => $stats['total'],
                'bulan' => $bulan,
                'tahun' => $tahun,
                'jenis' => $jenis_laporan,
                'status' => $status
            ]);

            return view('laporan.gangguan.index', compact(
                'data',
                'stats',
                'jenisStats',
                'bulan',
                'tahun',
                'namaBulan',
                'jenis_laporan',
                'status',
                'namaBulanIndo',
                'tahunOptions'
            ));

        } catch (\Exception $e) {
            Log::error('Error in laporan gangguan index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat laporan: ' . $e->getMessage());
        }
    }

    /**
     * Export ke Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $jenis_laporan = $request->get('jenis_laporan', '');
            $status = $request->get('status', '');

            // Query data
            $query = Gangguan::with(['barang', 'jenisBarang'])
                ->orderBy('tanggal_lapor', 'DESC');

            if ($bulan && $bulan != 'all') $query->whereMonth('tanggal_lapor', $bulan);
            if ($tahun && $tahun != 'all') $query->whereYear('tanggal_lapor', $tahun);
            if ($jenis_laporan && $jenis_laporan != 'all') $query->where('jenis_laporan', $jenis_laporan);
            if ($status && $status != 'all') {
                $query->whereRaw('LOWER(TRIM(status)) = ?', [strtolower(trim($status))]);
            }

            $data = $query->get();

            // Buat spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set properties
            $spreadsheet->getProperties()
                ->setCreator("SIPPTI+ BPS Jawa Tengah")
                ->setLastModifiedBy("SIPPTI+")
                ->setTitle("Laporan Gangguan IT")
                ->setSubject("Laporan Gangguan IT")
                ->setDescription("Laporan gangguan IT BPS Provinsi Jawa Tengah")
                ->setKeywords("gangguan it laporan bps jateng")
                ->setCategory("Laporan");

            // Header
            $namaBulanIndo = [
                'all' => 'Semua Bulan',
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
                '4' => 'April', '5' => 'Mei', '6' => 'Juni',
                '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
            ];
            
            $namaBulan = $namaBulanIndo[$bulan] ?? 'Semua Bulan';
            $periode = "Periode: {$namaBulan} {$tahun}";

            $sheet->setCellValue('A1', 'LAPORAN GANGGUAN IT');
            $sheet->setCellValue('A2', 'BPS PROVINSI JAWA TENGAH');
            $sheet->setCellValue('A3', $periode);
            $sheet->setCellValue('A4', 'Dicetak: ' . now()->format('d/m/Y H:i:s'));

            $sheet->mergeCells('A1:J1');
            $sheet->mergeCells('A2:J2');
            $sheet->mergeCells('A3:J3');
            $sheet->mergeCells('A4:J4');

            // Style header
            $headerStyle = [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);
            
            $subHeaderStyle = [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A2:J3')->applyFromArray($subHeaderStyle);

            $infoStyle = [
                'font' => ['size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ];
            $sheet->getStyle('A4:J4')->applyFromArray($infoStyle);

            // Column headers
            $headers = ['No', 'ID Gangguan', 'Tanggal Lapor', 'NIP', 'Nama', 'Unit Kerja', 'Jenis Laporan', 'Deskripsi', 'Status', 'Prioritas'];
            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '6', $header);
                $col++;
            }

            // Style column headers
            $sheet->getStyle('A6:J6')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2E86C1']
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                ]
            ]);

            // Data
            $row = 7;
            foreach ($data as $index => $item) {
                $deskripsi = $item->deskripsi_gangguan ?? $item->deskripsi_setting ?? $item->deskripsi_perangkat ?? '-';
                
                $sheet->setCellValue('A' . $row, $index + 1);
                $sheet->setCellValue('B' . $row, $item->id_gangguan);
                $sheet->setCellValue('C' . $row, Carbon::parse($item->tanggal_lapor)->format('d/m/Y'));
                $sheet->setCellValue('D' . $row, $item->nip);
                $sheet->setCellValue('E' . $row, $item->nama);
                $sheet->setCellValue('F' . $row, $item->unit_kerja);
                $sheet->setCellValue('G' . $row, $this->getJenisLaporanLabel($item->jenis_laporan));
                $sheet->setCellValue('H' . $row, $deskripsi);
                $sheet->setCellValue('I' . $row, $this->getStatusLabel($item->status));
                $sheet->setCellValue('J' . $row, $item->prioritas ?? 'Normal');
                
                $row++;
            }

            // Style data
            $lastRow = $row - 1;
            if ($lastRow >= 7) {
                $sheet->getStyle('A7:J' . $lastRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                    ],
                    'alignment' => ['vertical' => Alignment::VERTICAL_TOP]
                ]);

                // Wrap text for description column
                $sheet->getStyle('H7:H' . $lastRow)->getAlignment()->setWrapText(true);
            }

            // Auto size columns
            foreach (range('A', 'J') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Set column width for description
            $sheet->getColumnDimension('H')->setWidth(40);

            // Add summary
            $summaryRow = $row + 2;
            $sheet->setCellValue('A' . $summaryRow, 'SUMMARY:');
            
            // Count with CASE-INSENSITIVE
            $diajukan = $data->filter(function($item) {
                return strtolower(trim($item->status ?? '')) === 'diajukan';
            })->count();
            $proses = $data->filter(function($item) {
                return strtolower(trim($item->status ?? '')) === 'proses_perbaikan';
            })->count();
            $selesai = $data->filter(function($item) {
                return strtolower(trim($item->status ?? '')) === 'selesai';
            })->count();
            
            $sheet->setCellValue('A' . ($summaryRow + 1), 'Total Data: ' . $data->count());
            $sheet->setCellValue('A' . ($summaryRow + 2), 'Diajukan: ' . $diajukan);
            $sheet->setCellValue('A' . ($summaryRow + 3), 'Proses: ' . $proses);
            $sheet->setCellValue('A' . ($summaryRow + 4), 'Selesai: ' . $selesai);

            $sheet->getStyle('A' . $summaryRow . ':A' . ($summaryRow + 4))->getFont()->setBold(true);

            // Download
            $filename = "Laporan_Gangguan_IT_{$namaBulan}_{$tahun}.xlsx";
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"{$filename}\"");
            header('Cache-Control: max-age=0');
            header('Pragma: no-cache');

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;

        } catch (\Exception $e) {
            Log::error('Error exporting to Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengekspor ke Excel: ' . $e->getMessage());
        }
    }

    /**
     * Download PDF - Format Form Individual (Portrait)
     */
    public function downloadPDF(Request $request)
    {
        try {
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $jenis_laporan = $request->get('jenis_laporan', '');
            $status = $request->get('status', '');

            // Query data
            $query = Gangguan::with(['barang', 'jenisBarang'])
                ->orderBy('tanggal_lapor', 'DESC');

            if ($bulan && $bulan != 'all') $query->whereMonth('tanggal_lapor', $bulan);
            if ($tahun && $tahun != 'all') $query->whereYear('tanggal_lapor', $tahun);
            if ($jenis_laporan && $jenis_laporan != 'all') $query->where('jenis_laporan', $jenis_laporan);
            if ($status && $status != 'all') {
                $query->whereRaw('LOWER(TRIM(status)) = ?', [strtolower(trim($status))]);
            }

            $data = $query->get();

            // Hitung statistik dengan CASE-INSENSITIVE
            $stats = [
                'total' => $data->count(),
                'diajukan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'diajukan';
                })->count(),
                'proses_perbaikan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'proses_perbaikan';
                })->count(),
                'selesai' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'selesai';
                })->count(),
            ];

            // Nama bulan
            $namaBulanIndo = [
                'all' => 'Semua Bulan',
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
                '4' => 'April', '5' => 'Mei', '6' => 'Juni',
                '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
            ];
            
            $namaBulan = $namaBulanIndo[$bulan] ?? 'Semua Bulan';

            // Generate PDF dengan view pdf.blade.php
            $pdf = Pdf::loadView('laporan.gangguan.pdf', compact('data', 'namaBulan', 'tahun', 'jenis_laporan', 'status', 'stats'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'times',
                    'dpi' => 150,
                    'margin_top' => 15,
                    'margin_bottom' => 15,
                    'margin_left' => 20,
                    'margin_right' => 20,
                ]);

            $filename = "Laporan_Gangguan_IT_{$namaBulan}_{$tahun}.pdf";

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error generating PDF for download: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengunduh PDF: ' . $e->getMessage());
        }
    }

    /**
     * Cetak PDF - Format Form Individual (Portrait) + TOMBOL PRINT
     */
    public function cetak(Request $request)
    {
        try {
            $bulan = $request->get('bulan', date('m'));
            $tahun = $request->get('tahun', date('Y'));
            $jenis_laporan = $request->get('jenis_laporan', '');
            $status = $request->get('status', '');

            // Query data
            $query = Gangguan::with(['barang', 'jenisBarang'])
                ->orderBy('tanggal_lapor', 'DESC');

            if ($bulan && $bulan != 'all') $query->whereMonth('tanggal_lapor', $bulan);
            if ($tahun && $tahun != 'all') $query->whereYear('tanggal_lapor', $tahun);
            if ($jenis_laporan && $jenis_laporan != 'all') $query->where('jenis_laporan', $jenis_laporan);
            if ($status && $status != 'all') {
                $query->whereRaw('LOWER(TRIM(status)) = ?', [strtolower(trim($status))]);
            }

            $data = $query->get();

            // Hitung statistik
            $stats = [
                'total' => $data->count(),
                'diajukan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'diajukan';
                })->count(),
                'proses_perbaikan' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'proses_perbaikan';
                })->count(),
                'selesai' => $data->filter(function($item) {
                    return strtolower(trim($item->status ?? '')) === 'selesai';
                })->count(),
            ];

            // Nama bulan
            $namaBulanIndo = [
                'all' => 'Semua Bulan',
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                '1' => 'Januari', '2' => 'Februari', '3' => 'Maret',
                '4' => 'April', '5' => 'Mei', '6' => 'Juni',
                '7' => 'Juli', '8' => 'Agustus', '9' => 'September',
            ];
            
            $namaBulan = $namaBulanIndo[$bulan] ?? 'Semua Bulan';

            // Return view langsung untuk cetak (dengan tombol print)
            return view('laporan.gangguan.cetak', compact('data', 'namaBulan', 'tahun', 'jenis_laporan', 'status', 'stats'));

        } catch (\Exception $e) {
            Log::error('Error generating cetak view: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mencetak laporan: ' . $e->getMessage());
        }
    }

    /**
     * Get label for jenis laporan
     */
    private function getJenisLaporanLabel($jenis)
    {
        $labels = [
            'gangguan_jaringan' => 'Gangguan Jaringan',
            'setting_jaringan' => 'Setting Jaringan',
            'gangguan_perangkat' => 'Gangguan Perangkat'
        ];
        
        return $labels[$jenis] ?? $jenis;
    }

    /**
     * Get label for status
     */
    private function getStatusLabel($status)
    {
        // Normalize status
        $normalizedStatus = strtolower(trim($status ?? ''));
        
        $labels = [
            'diajukan' => 'Diajukan',
            'proses_perbaikan' => 'Proses Perbaikan',
            'selesai' => 'Selesai'
        ];
        
        return $labels[$normalizedStatus] ?? ucfirst(str_replace('_', ' ', $status));
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats()
    {
        try {
            $total = Gangguan::count();
            $today = Gangguan::whereDate('tanggal_lapor', today())->count();
            $thisMonth = Gangguan::whereMonth('tanggal_lapor', date('m'))->whereYear('tanggal_lapor', date('Y'))->count();
            
            // CASE-INSENSITIVE count
            $pending = Gangguan::whereRaw('LOWER(TRIM(status)) = ?', ['diajukan'])->count();

            $stats = [
                'total' => $total,
                'today' => $today,
                'this_month' => $thisMonth,
                'pending' => $pending
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting dashboard stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik dashboard'
            ], 500);
        }
    }
}

