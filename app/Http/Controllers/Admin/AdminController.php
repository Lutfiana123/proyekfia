<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kerusakan;
use App\Models\Barang;
use App\Models\JenisBarang;
use App\Models\Peminjaman;
use App\Models\Gangguan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        try {
            // === DATA TERBARU ===
            $latestKerusakan = Kerusakan::with('barang')
                ->orderBy('tgl_lapor', 'desc')
                ->take(5)
                ->get();

            $latestPeminjaman = Peminjaman::with('barang')
                ->orderBy('tgl_pinjam', 'desc')
                ->take(5)
                ->get();

            $latestGangguan = Gangguan::orderBy('tanggal_lapor', 'desc')
                ->take(5)
                ->get();

            // === STATISTIK UTAMA ===
            $totalPegawai = Schema::hasTable('pegawai') ? DB::table('pegawai')->count() : 0;

            $totalKerusakan = Kerusakan::count();
            $totalPeminjaman = Peminjaman::count();
            $totalGangguan = Gangguan::count();
            $totalBarang = Barang::count();

            $kerusakanAktif = Kerusakan::whereIn('status', ['Pending', 'Proses'])->count();
            $kerusakanSelesai = Kerusakan::where('status', 'Selesai')->count();

            $peminjamanAktif = Peminjaman::where('status', 'Dipinjam')->count();
            $peminjamanSelesai = Peminjaman::where('status', 'Dikembalikan')->count();

            $gangguanTerbuka = Gangguan::whereIn('status', ['Diajukan', 'Proses Perbaikan'])->count();
            $gangguanSelesai = Gangguan::where('status', 'Selesai')->count();

            // === DATA UNTUK CHART ===
            $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();

            $monthlyKerusakan = Kerusakan::select(
                    DB::raw('DATE_FORMAT(tgl_lapor, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tgl_lapor', '>=', $sixMonthsAgo)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $monthlyPeminjaman = Peminjaman::select(
                    DB::raw('DATE_FORMAT(tgl_pinjam, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tgl_pinjam', '>=', $sixMonthsAgo)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            $monthlyGangguan = Gangguan::select(
                    DB::raw('DATE_FORMAT(tanggal_lapor, "%Y-%m") as month'),
                    DB::raw('COUNT(*) as count')
                )
                ->where('tanggal_lapor', '>=', $sixMonthsAgo)
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            // Status distribution
            $kerusakanByStatus = Kerusakan::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            $peminjamanByStatus = Peminjaman::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            $gangguanByStatus = Gangguan::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            // === TOP USERS ===
            $topFromKerusakan = Kerusakan::select('nip', 'nama', DB::raw('COUNT(*) as total_kerusakan'))
                ->groupBy('nip', 'nama')
                ->orderByDesc('total_kerusakan')
                ->take(5)
                ->get();

            $topUsers = $topFromKerusakan->map(function ($row) {
                return [
                    'nip' => $row->nip,
                    'nama' => $row->nama,
                    'unit_kerja' => null,
                    'total' => $row->total_kerusakan
                ];
            });

            // === TOP BARANG ===
            $kerusakanCount = Kerusakan::select('id_barang', DB::raw('COUNT(*) as c'))
                ->groupBy('id_barang');

            $peminjamanCount = Peminjaman::select('id_barang', DB::raw('COUNT(*) as c'))
                ->groupBy('id_barang');

            $topBarang = Barang::select(
                    'barang.id_barang',
                    'barang.nama_barang',
                    'jenis_barang.nm_jenis as jenis',
                    DB::raw('COALESCE(k.c,0) as total_kerusakan'),
                    DB::raw('COALESCE(p.c,0) as total_peminjaman'),
                    DB::raw('(COALESCE(k.c,0) + COALESCE(p.c,0)) as total_all')
                )
                ->leftJoinSub($kerusakanCount, 'k', function ($join) {
                    $join->on('barang.id_barang', '=', 'k.id_barang');
                })
                ->leftJoinSub($peminjamanCount, 'p', function ($join) {
                    $join->on('barang.id_barang', '=', 'p.id_barang');
                })
                ->leftJoin('jenis_barang', 'jenis_barang.id_jenis', '=', 'barang.id_jenis')
                ->orderByDesc('total_all')
                ->take(5)
                ->get()
                ->map(function ($b) {
                    return [
                        'id_barang' => $b->id_barang,
                        'nama_barang' => $b->nama_barang,
                        'jenis' => $b->jenis ?? 'Tidak Diketahui',
                        'total' => (int) $b->total_all
                    ];
                });

            Log::info('Dashboard admin diakses oleh: ' . session('nama') . ' (Level: ' . session('level') . ')');

            return view('admin.dashboard', compact(
                'totalKerusakan','kerusakanAktif','kerusakanSelesai',
                'totalPeminjaman','peminjamanAktif','peminjamanSelesai',
                'totalGangguan','gangguanTerbuka','gangguanSelesai',
                'totalBarang','totalPegawai',
                'latestKerusakan','latestPeminjaman','latestGangguan',
                'monthlyKerusakan','monthlyPeminjaman','monthlyGangguan',
                'kerusakanByStatus','peminjamanByStatus','gangguanByStatus',
                'topBarang','topUsers'
            ));

        } catch (\Exception $e) {
            Log::error('Error in AdminController@index: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat dashboard');
        }
    }

    // =========================
    // API FUNCTIONS
    // =========================

    public function getAdminUsers()
    {
        try {
            $adminUsers = User::where('level', 'admin')
                ->select('id', 'username', 'nip', 'nama')
                ->get();

            return response()->json(['success' => true, 'data' => $adminUsers]);
        } catch (\Exception $e) {
            Log::error('Error getAdminUsers: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data admin'], 500);
        }
    }

    // ===== Kerusakan =====
    public function getDataKerusakan()
    {
        try {
            $kerusakan = Kerusakan::with(['barang.jenisBarang'])
                ->orderBy('tgl_lapor', 'desc')
                ->get();
            return response()->json(['success' => true, 'data' => $kerusakan]);
        } catch (\Exception $e) {
            Log::error('Error getDataKerusakan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data kerusakan'], 500);
        }
    }

    public function updateKerusakan(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:kerusakan,id_rusak',
                'status' => 'required|in:Pending,Proses,Selesai',
                'level' => 'nullable|string',
                'petugas_penerima' => 'nullable|string|max:255',
                'petugas_perbaikan' => 'nullable|string|max:255',
                'penanganan' => 'nullable|string',
                'tgl_kembali' => 'nullable|date',
            ]);

            $kerusakan = Kerusakan::findOrFail($request->id);
            $kerusakan->update($request->only([
                'status', 'level', 'petugas_penerima', 'petugas_perbaikan', 'penanganan', 'tgl_kembali'
            ]));

            Log::info('Update kerusakan oleh admin: ' . session('nama'), ['id' => $kerusakan->id_rusak ?? $kerusakan->id]);
            return response()->json(['success' => true, 'message' => 'Kerusakan berhasil diupdate']);
        } catch (\Exception $e) {
            Log::error('Error updateKerusakan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal update kerusakan'], 500);
        }
    }

    public function showKerusakan($id)
    {
        try {
            $data = Kerusakan::with(['barang.jenisBarang'])->findOrFail($id);
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Data kerusakan tidak ditemukan'], 404);
        }
    }

    // ===== Peminjaman =====
    public function getDataPeminjaman()
    {
        try {
            $peminjaman = Peminjaman::with(['barang.jenisBarang'])
                ->orderBy('tgl_pinjam', 'desc')
                ->get();
            return response()->json(['success' => true, 'data' => $peminjaman]);
        } catch (\Exception $e) {
            Log::error('Error getDataPeminjaman: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data peminjaman'], 500);
        }
    }

    public function updatePeminjaman(Request $request)
    {
        try {
            $request->validate([
                'id_pinjam' => 'required|exists:peminjaman,id_pinjam',
                'status' => 'required|in:Diajukan,Dipinjam,Dikembalikan',
                'petugas_pemberi' => 'nullable|string|max:20',
                'petugas_penerima' => 'nullable|string|max:20',
                'tgl_pinjam' => 'nullable|date',
                'tgl_rencana_kembali' => 'nullable|date',
                'tgl_kembali_aktual' => 'nullable|date',
            ]);

            $peminjaman = Peminjaman::findOrFail($request->id_pinjam);
            $peminjaman->update($request->only([
                'status', 'petugas_pemberi', 'petugas_penerima', 'tgl_pinjam', 'tgl_rencana_kembali', 'tgl_kembali_aktual'
            ]));

            Log::info('Update peminjaman oleh admin: ' . session('nama'), ['id' => $peminjaman->id_pinjam]);
            return response()->json(['success' => true, 'message' => 'Peminjaman berhasil diupdate']);
        } catch (\Exception $e) {
            Log::error('Error updatePeminjaman: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal update peminjaman'], 500);
        }
    }

    public function showPeminjaman($id_pinjam)
    {
        try {
            $data = Peminjaman::with(['barang.jenisBarang'])->findOrFail($id_pinjam);
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Data peminjaman tidak ditemukan'], 404);
        }
    }

    // ===== Gangguan =====
    public function getDataGangguan()
    {
        try {
            $gangguan = Gangguan::orderBy('tanggal_lapor', 'desc')->get();
            return response()->json(['success' => true, 'data' => $gangguan]);
        } catch (\Exception $e) {
            Log::error('Error getDataGangguan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil data gangguan'], 500);
        }
    }

    public function updateGangguan(Request $request)
    {
        try {
            $request->validate([
                'id_gangguan' => 'required|exists:gangguan,id_gangguan',
                'status' => 'required|in:Diajukan,Proses Perbaikan,Selesai',
                'catatan_admin' => 'nullable|string',
                'tanggal_selesai' => 'nullable|date',
            ]);

            $gangguan = Gangguan::findOrFail($request->id_gangguan);
            $gangguan->update($request->only(['status','catatan_admin','tanggal_selesai']));

            Log::info('Update gangguan oleh admin: ' . session('nama'), ['id' => $gangguan->id_gangguan]);
            return response()->json(['success' => true, 'message' => 'Gangguan berhasil diupdate']);
        } catch (\Exception $e) {
            Log::error('Error updateGangguan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal update gangguan'], 500);
        }
    }

    public function showGangguan($id_gangguan)
    {
        try {
            $data = Gangguan::findOrFail($id_gangguan);
            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Data gangguan tidak ditemukan'], 404);
        }
    }

    // ===== Statistik JSON API =====
    public function getStats()
    {
        try {
            $stats = [
                'totalKerusakan'  => Kerusakan::count(),
                'totalPeminjaman' => Peminjaman::count(),
                'totalGangguan'   => Gangguan::count(),
                'totalBarang'     => Barang::count(),
                'totalPegawai'    => Schema::hasTable('pegawai') ? DB::table('pegawai')->count() : 0,
                'pending' => [
                    'kerusakan' => Kerusakan::where('status', 'Pending')->count(),
                    'peminjaman' => Peminjaman::where('status', 'Diajukan')->count(),
                    'gangguan' => Gangguan::where('status', 'Diajukan')->count(),
                ],
                'selesai' => [
                    'kerusakan' => Kerusakan::where('status', 'Selesai')->count(),
                    'peminjaman' => Peminjaman::where('status', 'Dikembalikan')->count(),
                    'gangguan' => Gangguan::where('status', 'Selesai')->count(),
                ],
            ];

            return response()->json(['success' => true, 'data' => $stats]);
        } catch (\Exception $e) {
            Log::error('Error getStats: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal mengambil statistik'], 500);
        }
    }
}
