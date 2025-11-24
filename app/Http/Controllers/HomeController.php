<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('session.auth');
    }

    public function index()
    {
        try {
            Log::info('=== HOME DASHBOARD START ===');
            
            // ========== KERUSAKAN TERBARU (REAL-TIME) ==========
            $totalKerusakan = DB::table('rusak')->count();
            
            // ✅ Status aktif - KONSISTEN dengan normalisasi
            $kerusakanAktif = DB::table('rusak')
                ->where(function($query) {
                    $query->whereNotIn(DB::raw('LOWER(status)'), ['selesai', 'done', 'completed', 'diperbaiki', 'closed'])
                          ->orWhereNull('status');
                })
                ->count();
            
            // ✅ QUERY BENAR: Ambil 5 data terbaru berdasarkan ID tertinggi (auto-increment)
            $rusak = DB::table('kerusakan as r')
                ->leftJoin('barang as b', 'r.id_barang', '=', 'b.id_barang')
                ->select(
                    'r.id_rusak',
                    'r.id_barang',
                    'r.tgl_lapor',
                    'r.status',
                    'r.created_at',
                    DB::raw('COALESCE(b.merk, b.nama_barang, "Barang Tidak Diketahui") as nama_barang')
                )
                ->whereNotNull('r.id_rusak') // ✅ Pastikan data valid
                ->orderBy('r.id_rusak', 'desc') // ✅ Sort by ID (auto-increment) = TERBARU
                ->limit(5)
                ->get();

            Log::info('✅ Kerusakan loaded', [
                'total' => $totalKerusakan,
                'aktif' => $kerusakanAktif,
                'data_count' => $rusak->count()
            ]);

            // ========== PEMINJAMAN TERBARU (by created_at) ==========
            $totalPeminjaman = DB::table('peminjaman')->count();
            
            $peminjamanAktif = DB::table('peminjaman')
                ->where(function($q) {
                    $q->whereNull('tgl_kembali_aktual')
                      ->orWhereIn('status', ['Pending', 'Dipinjam']);
                })
                ->count();
            
            // ✅ Sort HANYA berdasarkan created_at
            $pinjam_kembali = DB::table('peminjaman as pk')
                ->leftJoin('barang as b', 'pk.id_barang', '=', 'b.id_barang')
                ->leftJoin('dash_pegawai as p', function($join) {
                    $join->on('pk.nip', '=', 'p.nipbaru')
                         ->orOn('pk.nip', '=', 'p.niplama');
                })
                ->select(
                    'pk.id_pinjam',
                    'pk.id_barang',
                    'pk.nip',
                    'pk.tgl_pinjam',
                    'pk.tgl_rencana_kembali',
                    'pk.tgl_kembali_aktual',
                    'pk.status',
                    'pk.created_at', // ✅ Ambil created_at
                    DB::raw('COALESCE(pk.nama, p.nama, pk.nip, "N/A") as nama'),
                    DB::raw('COALESCE(pk.nama_barang, b.merk, b.nama_barang, "Barang Tidak Diketahui") as nama_barang'),
                    DB::raw('COALESCE(pk.unit_kerja, pk.bidang, p.unitkerja, "N/A") as unit_kerja')
                )
                ->orderBy('pk.created_at', 'desc') // ✅ HANYA sort by created_at
                ->limit(5)
                ->get();

            Log::info('✅ Peminjaman loaded', [
                'total' => $totalPeminjaman,
                'aktif' => $peminjamanAktif,
                'data_count' => $pinjam_kembali->count(),
                'latest_created' => $pinjam_kembali->first()->created_at ?? 'none'
            ]);

            // ========== GANGGUAN TERBARU (by created_at) ==========
            $totalGangguan = DB::table('gangguan')->count();
            $gangguanTerbuka = DB::table('gangguan')
                ->whereNotIn('status', ['Selesai', 'Closed'])
                ->count();
            
            // ✅ Sort HANYA berdasarkan created_at
            $gangguan = DB::table('gangguan as g')
                ->leftJoin('barang as b', 'g.id_barang', '=', 'b.id_barang')
                ->select(
                    'g.id_gangguan',
                    'g.id_barang',
                    'g.tanggal_lapor',
                    'g.jenis_laporan',
                    'g.pilih_perangkat',
                    'g.status',
                    'g.created_at', // ✅ Ambil created_at
                    DB::raw('CASE 
                        WHEN g.jenis_laporan = "gangguan_jaringan" THEN CONCAT("Gangguan Jaringan - ", SUBSTRING(COALESCE(g.deskripsi_gangguan, ""), 1, 30))
                        WHEN g.jenis_laporan = "setting_jaringan" THEN CONCAT("Setting Jaringan - ", SUBSTRING(COALESCE(g.deskripsi_setting, ""), 1, 30))
                        WHEN g.jenis_laporan = "gangguan_perangkat" THEN CONCAT("Gangguan Perangkat - ", SUBSTRING(COALESCE(g.deskripsi_perangkat, ""), 1, 30))
                        ELSE COALESCE(b.merk, b.nama_barang, g.pilih_perangkat, "Gangguan Tidak Diketahui")
                    END as judul')
                )
                ->orderBy('g.created_at', 'desc') // ✅ HANYA sort by created_at
                ->limit(5)
                ->get();

            Log::info('✅ Gangguan loaded', [
                'total' => $totalGangguan,
                'terbuka' => $gangguanTerbuka,
                'data_count' => $gangguan->count()
            ]);

            // ========== BARANG ==========
            $totalBarang = DB::table('barang')->count();

            Log::info('=== HOME DASHBOARD END ===');

            return view('home', [
                'totalKerusakan'   => $totalKerusakan,
                'kerusakanAktif'   => $kerusakanAktif,
                'rusak'            => $rusak,
                
                'totalPeminjaman'  => $totalPeminjaman,
                'peminjamanAktif'  => $peminjamanAktif,
                'pinjam_kembali'   => $pinjam_kembali,
                
                'totalGangguan'    => $totalGangguan,
                'gangguanTerbuka'  => $gangguanTerbuka,
                'gangguan'         => $gangguan,
                
                'totalBarang'      => $totalBarang,
            ]);

        } catch (\Exception $e) {
            Log::error('❌ HOME ERROR: ' . $e->getMessage());
            
            return view('home', [
                'totalKerusakan'   => 0,
                'kerusakanAktif'   => 0,
                'rusak'            => collect([]),
                'totalPeminjaman'  => 0,
                'peminjamanAktif'  => 0,
                'pinjam_kembali'   => collect([]),
                'totalGangguan'    => 0,
                'gangguanTerbuka'  => 0,
                'gangguan'         => collect([]),
                'totalBarang'      => 0,
            ]);
        }
    }

    public function getStats()
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'totalKerusakan'   => DB::table('rusak')->count(),
                    'kerusakanAktif'   => DB::table('rusak')->whereNotIn('status', ['Selesai', 'Diperbaiki', 'Closed'])->count(),
                    'totalPeminjaman'  => DB::table('peminjaman')->count(),
                    'peminjamanAktif'  => DB::table('peminjaman')->where(function($q) {
                        $q->whereNull('tgl_kembali_aktual')->orWhere('status', 'Dipinjam');
                    })->count(),
                    'totalGangguan'    => DB::table('gangguan')->count(),
                    'gangguanTerbuka'  => DB::table('gangguan')->whereNotIn('status', ['Selesai', 'Closed'])->count(),
                    'totalBarang'      => DB::table('barang')->count(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}