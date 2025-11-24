<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['session.auth', 'admin']);
    }

    public function index()
    {
        try {
            Log::info('=== ADMIN DASHBOARD START ===');

            // =========================
            // STATISTICS
            // =========================
            $totalKerusakan = DB::table('kerusakan')->count();
            $kerusakanAktif = DB::table('kerusakan')
                ->whereIn('status', ['diajukan', 'proses_perbaikan'])
                ->count();
            $kerusakanSelesai = DB::table('kerusakan')
                ->where('status', 'selesai')
                ->count();

            $totalPeminjaman = DB::table('peminjaman')->count();
            $peminjamanAktif = DB::table('peminjaman')
                ->where(function ($q) {
                    $q->whereNull('tgl_kembali_aktual')
                      ->orWhereIn('status', ['pending', 'dipinjam']);
                })
                ->count();
            $peminjamanSelesai = DB::table('peminjaman')
                ->whereNotNull('tgl_kembali_aktual')
                ->count();

            $totalGangguan = DB::table('gangguan')->count();
            $gangguanTerbuka = DB::table('gangguan')
                ->whereIn('status', ['diajukan', 'proses_perbaikan'])
                ->count();
            $gangguanSelesai = DB::table('gangguan')
                ->where('status', 'selesai')
                ->count();

            $totalBarang = DB::table('barang')->count();
            $totalPegawai = DB::table('dash_pegawai')->count();

            // =========================
            // LATEST 10 DATA
            // =========================
            $latestKerusakan = DB::table('kerusakan as k')
                ->leftJoin('barang as b', 'k.id_barang', '=', 'b.id_barang')
                ->leftJoin('dash_pegawai as p', function ($join) {
                    $join->on('k.nip', '=', 'p.nipbaru')
                         ->orOn('k.nip', '=', 'p.niplama');
                })
                ->select(
                    'k.id_rusak',
                    'k.id_barang',
                    'k.nip',
                    'k.tgl_lapor',
                    'k.status',
                    'k.created_at',
                    DB::raw('COALESCE(b.merk, b.nama_barang, "Barang Tidak Diketahui") as nama_barang'),
                    DB::raw('COALESCE(p.nama, k.nip, "N/A") as nama_pelapor'),
                    DB::raw('COALESCE(p.unitkerja, "N/A") as unit_kerja')
                )
                ->orderBy('k.created_at', 'desc')
                ->limit(10)
                ->get();

            $latestPeminjaman = DB::table('peminjaman as pm')
                ->leftJoin('barang as b', 'pm.id_barang', '=', 'b.id_barang')
                ->leftJoin('dash_pegawai as p', function ($join) {
                    $join->on('pm.nip', '=', 'p.nipbaru')
                         ->orOn('pm.nip', '=', 'p.niplama');
                })
                ->select(
                    'pm.id_pinjam',
                    'pm.id_barang',
                    'pm.nip',
                    'pm.tgl_pinjam',
                    'pm.tgl_rencana_kembali',
                    'pm.tgl_kembali_aktual',
                    'pm.status',
                    'pm.created_at',
                    DB::raw('COALESCE(pm.nama, p.nama, pm.nip, "N/A") as nama_peminjam'),
                    DB::raw('COALESCE(pm.nama_barang, b.merk, b.nama_barang, "Barang Tidak Diketahui") as nama_barang'),
                    DB::raw('COALESCE(pm.unit_kerja, pm.bidang, p.unitkerja, "N/A") as unit_kerja')
                )
                ->orderBy('pm.created_at', 'desc')
                ->limit(10)
                ->get();

            // =========================
            // FIX COLLATION ISSUE — LATEST GANGGUAN
            // =========================
            $latestGangguan = DB::table('gangguan as g')
                ->leftJoin('barang as b', 'g.id_barang', '=', 'b.id_barang')
                ->leftJoin('dash_pegawai as p', function ($join) {
                    $join->on('g.nip', '=', 'p.nipbaru')
                         ->orOn('g.nip', '=', 'p.niplama');
                })
                ->select(
                    'g.id_gangguan',
                    'g.id_barang',
                    'g.nip',
                    'g.tanggal_lapor',
                    'g.jenis_laporan',
                    'g.status',
                    'g.created_at',
                    DB::raw('COALESCE(p.nama, g.nip, "N/A") as nama_pelapor'),
                    DB::raw('COALESCE(p.unitkerja, "N/A") as unit_kerja'),

                    DB::raw('CASE
                        WHEN g.jenis_laporan = "gangguan_jaringan" THEN CONCAT(
                            "Gangguan Jaringan - ",
                            SUBSTRING(COALESCE(g.deskripsi_gangguan COLLATE utf8mb4_unicode_ci, ""), 1, 30)
                        )
                        WHEN g.jenis_laporan = "setting_jaringan" THEN CONCAT(
                            "Setting Jaringan - ",
                            SUBSTRING(COALESCE(g.deskripsi_setting COLLATE utf8mb4_unicode_ci, ""), 1, 30)
                        )
                        WHEN g.jenis_laporan = "gangguan_perangkat" THEN CONCAT(
                            "Gangguan Perangkat - ",
                            SUBSTRING(COALESCE(g.deskripsi_perangkat COLLATE utf8mb4_unicode_ci, ""), 1, 30)
                        )
                        ELSE COALESCE(
                            b.merk COLLATE utf8mb4_unicode_ci,
                            b.nama_barang COLLATE utf8mb4_unicode_ci,
                            g.pilih_perangkat COLLATE utf8mb4_unicode_ci,
                            "Gangguan Tidak Diketahui"
                        )
                    END as judul')
                )
                ->orderBy('g.created_at', 'desc')
                ->limit(10)
                ->get();

            // =========================
            // STATUS DISTRIBUTION
            // =========================
            $kerusakanByStatus = DB::table('kerusakan')
                ->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            $peminjamanByStatus = DB::table('peminjaman')
                ->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            $gangguanByStatus = DB::table('gangguan')
                ->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            // =========================
            // MONTHLY TRENDS — LAST 6 MONTHS
            // =========================
            $monthlyKerusakan = DB::table('kerusakan')
                ->select(
                    DB::raw('DATE_FORMAT(tgl_lapor, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tgl_lapor', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $monthlyPeminjaman = DB::table('peminjaman')
                ->select(
                    DB::raw('DATE_FORMAT(tgl_pinjam, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tgl_pinjam', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $monthlyGangguan = DB::table('gangguan')
                ->select(
                    DB::raw('DATE_FORMAT(tanggal_lapor, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tanggal_lapor', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            // =========================
            // TOP USERS
            // =========================
            $topUsers = DB::table(DB::raw('(
                SELECT nip, COUNT(*) as total_aktivitas FROM kerusakan GROUP BY nip
                UNION ALL
                SELECT nip, COUNT(*) as total_aktivitas FROM peminjaman GROUP BY nip
                UNION ALL
                SELECT nip, COUNT(*) as total_aktivitas FROM gangguan GROUP BY nip
            ) as combined'))
                ->select('nip', DB::raw('SUM(total_aktivitas) as total'))
                ->groupBy('nip')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    $pegawai = DB::table('dash_pegawai')
                        ->where('nipbaru', $item->nip)
                        ->orWhere('niplama', $item->nip)
                        ->first();

                    return [
                        'nip' => $item->nip,
                        'nama' => $pegawai->nama ?? 'N/A',
                        'unit_kerja' => $pegawai->unitkerja ?? 'N/A',
                        'total' => $item->total
                    ];
                });

            // =========================
            // TOP BARANG
            // =========================
            $topBarang = DB::table(DB::raw('(
                SELECT id_barang FROM kerusakan WHERE id_barang IS NOT NULL
                UNION ALL
                SELECT id_barang FROM peminjaman WHERE id_barang IS NOT NULL
                UNION ALL
                SELECT id_barang FROM gangguan WHERE id_barang IS NOT NULL
            ) as combined'))
                ->select('id_barang', DB::raw('COUNT(*) as total'))
                ->groupBy('id_barang')
                ->orderBy('total', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    $barang = DB::table('barang')
                        ->where('id_barang', $item->id_barang)
                        ->first();

                    return [
                        'id_barang' => $item->id_barang,
                        'nama_barang' => $barang->merk ?? $barang->nama_barang ?? 'N/A',
                        'jenis' => $barang->jenis ?? 'N/A',
                        'total' => $item->total
                    ];
                });

            Log::info('✅ Admin Dashboard loaded', [
                'total_kerusakan' => $totalKerusakan,
                'total_peminjaman' => $totalPeminjaman,
                'total_gangguan' => $totalGangguan
            ]);

            return view('admin.dashboard', compact(
                'totalKerusakan',
                'kerusakanAktif',
                'kerusakanSelesai',
                'totalPeminjaman',
                'peminjamanAktif',
                'peminjamanSelesai',
                'totalGangguan',
                'gangguanTerbuka',
                'gangguanSelesai',
                'totalBarang',
                'totalPegawai',
                'latestKerusakan',
                'latestPeminjaman',
                'latestGangguan',
                'kerusakanByStatus',
                'peminjamanByStatus',
                'gangguanByStatus',
                'monthlyKerusakan',
                'monthlyPeminjaman',
                'monthlyGangguan',
                'topUsers',
                'topBarang'
            ));

        } catch (\Exception $e) {
            Log::error('❌ ADMIN DASHBOARD ERROR: ' . $e->getMessage());

            return view('admin.dashboard', [
                'totalKerusakan' => 0,
                'kerusakanAktif' => 0,
                'kerusakanSelesai' => 0,
                'totalPeminjaman' => 0,
                'peminjamanAktif' => 0,
                'peminjamanSelesai' => 0,
                'totalGangguan' => 0,
                'gangguanTerbuka' => 0,
                'gangguanSelesai' => 0,
                'totalBarang' => 0,
                'totalPegawai' => 0,
                'latestKerusakan' => collect([]),
                'latestPeminjaman' => collect([]),
                'latestGangguan' => collect([]),
                'kerusakanByStatus' => collect([]),
                'peminjamanByStatus' => collect([]),
                'gangguanByStatus' => collect([]),
                'monthlyKerusakan' => collect([]),
                'monthlyPeminjaman' => collect([]),
                'monthlyGangguan' => collect([]),
                'topUsers' => collect([]),
                'topBarang' => collect([])
            ]);
        }
    }

    public function getStats()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'totalKerusakan' => DB::table('kerusakan')->count(),
                    'kerusakanAktif' => DB::table('kerusakan')->whereIn('status', ['diajukan', 'proses_perbaikan'])->count(),
                    'kerusakanSelesai' => DB::table('kerusakan')->where('status', 'selesai')->count(),
                    'totalPeminjaman' => DB::table('peminjaman')->count(),
                    'peminjamanAktif' => DB::table('peminjaman')->where(function($q) {
                        $q->whereNull('tgl_kembali_aktual')->orWhere('status', 'dipinjam');
                    })->count(),
                    'peminjamanSelesai' => DB::table('peminjaman')->whereNotNull('tgl_kembali_aktual')->count(),
                    'totalGangguan' => DB::table('gangguan')->count(),
                    'gangguanTerbuka' => DB::table('gangguan')->whereIn('status', ['diajukan', 'proses_perbaikan'])->count(),
                    'gangguanSelesai' => DB::table('gangguan')->where('status', 'selesai')->count(),
                    'totalBarang' => DB::table('barang')->count(),
                    'totalPegawai' => DB::table('dash_pegawai')->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
