<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Kerusakan;
use App\Models\Pegawai;
use App\Models\Barang;
use App\Models\JenisBarang;

class KerusakanController extends Controller
{
    /**
     * ========================================
     * GENERATE ID RUSAK OTOMATIS
     * ========================================
     */
    private function generateIdRusak()
    {
        $lastKerusakan = Kerusakan::where('id_rusak', 'like', 'RSK-%')
            ->orderBy('id_rusak', 'desc')
            ->first();

        if (!$lastKerusakan || !$lastKerusakan->id_rusak) {
            return 'RSK-001';
        }

        $lastNumber = (int) substr($lastKerusakan->id_rusak, 4);
        $newNumber = $lastNumber + 1;

        return 'RSK-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * ========================================
     * INDEX - LIST SEMUA KERUSAKAN
     * ========================================
     */
    public function index(Request $request)
    {
        $query = Kerusakan::with(['pegawai', 'barang']);

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Prioritas
        if ($request->filled('prioritas')) {
            $query->where('level', $request->prioritas);
        }

        // Search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('id_rusak', 'like', "%{$searchTerm}%")
                  ->orWhere('deskripsi_rusak', 'like', "%{$searchTerm}%")
                  ->orWhere('nama', 'like', "%{$searchTerm}%")
                  ->orWhere('nip', 'like', "%{$searchTerm}%")
                  ->orWhere('bidang', 'like', "%{$searchTerm}%");
            });
        }

        $kerusakan = $query->orderBy('tgl_lapor', 'desc')->paginate(10);

        return view('kerusakan.index', compact('kerusakan'));
    }

    /**
     * ========================================
     * CREATE - FORM LAPOR KERUSAKAN BARU
     * ========================================
     */
    public function create()
    {
        $currentUser = Auth::user();

        // ✅ Ambil SEMUA ruangan UNIK dari tabel barang
        $daftarRuangan = Barang::select('lokasi')
            ->whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->where('lokasi', '!=', '-')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        Log::info('✅ [CREATE] Daftar Ruangan:', ['count' => count($daftarRuangan), 'data' => $daftarRuangan]);

        // Pegawai untuk dropdown (optional)
        $pegawai = Pegawai::select('nipbaru as nip', 'nama')
            ->orderBy('nama')
            ->get();

        return view('kerusakan.create', compact('daftarRuangan', 'pegawai', 'currentUser'));
    }

    /**
     * ========================================
     * STORE - SIMPAN LAPORAN KERUSAKAN
     * ========================================
     */
    public function store(Request $request)
    {
        Log::info('📝 [STORE] Request data:', $request->all());

        $validated = $request->validate([
            'nama'                => 'required|string|max:255',
            'nip'                 => 'required|string|max:50',
            'bidang'              => 'nullable|string|max:255',
            'ruangan'             => 'required|string',
            'id_jenis'            => 'required',
            'id_barang'           => 'required|string|exists:barang,id_barang',
            'tanggal_lapor'       => 'required|date',
            'deskripsi_rusak'     => 'required|string',
            'gambar'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ Validasi manual id_jenis (harus sesuai dengan yang ada di tabel barang)
        $barang = Barang::where('id_barang', $validated['id_barang'])->first();
        if (!$barang || $barang->id_jenis !== $validated['id_jenis']) {
            return back()->withErrors([
                'id_barang' => 'Jenis barang tidak sesuai dengan barang yang dipilih.'
            ])->withInput();
        }

        // ✅ Validasi barang sesuai ruangan
        $barangExists = Barang::where('id_barang', $validated['id_barang'])
            ->where('lokasi', $validated['ruangan'])
            ->exists();

        if (!$barangExists) {
            return back()->withErrors([
                'id_barang' => 'Barang tidak sesuai dengan ruangan yang dipilih.'
            ])->withInput();
        }

        $kerusakanData = [
            'id_rusak'          => $this->generateIdRusak(),
            'nama'              => $validated['nama'],
            'nip'               => $validated['nip'],
            'bidang'            => $validated['bidang'] ?? '-',
            'id_jenis'          => $validated['id_jenis'], // Ambil dari form
            'id_barang'         => $validated['id_barang'],
            'tgl_lapor'         => $validated['tanggal_lapor'],
            'deskripsi_rusak'   => $validated['deskripsi_rusak'],
            'status'            => 'diajukan',
            'petugas_penerima'  => null,
            'tgl_kembali'       => null,
            'petugas_perbaikan' => null,
            'level'             => null,
        ];

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $uploadPath = public_path('uploads/kerusakan');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $kerusakanData['gambar'] = $filename;
        }

        Kerusakan::create($kerusakanData);

        Log::info('✅ [STORE] Kerusakan created:', ['id' => $kerusakanData['id_rusak']]);

        return redirect()->route('kerusakan.index')
            ->with('success', 'Laporan kerusakan berhasil disimpan dengan ID: ' . $kerusakanData['id_rusak']);
    }

    /**
     * ========================================
     * EDIT - FORM EDIT KERUSAKAN
     * ========================================
     */
    public function edit(string $id)
    {
        $kerusakan = Kerusakan::with(['barang'])
            ->findOrFail($id);

        $currentUser = Auth::user();

        // ✅ Ambil SEMUA ruangan dari tabel barang
        $daftarRuangan = Barang::select('lokasi')
            ->whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->where('lokasi', '!=', '-')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        Log::info('✅ [EDIT] Form opened:', [
            'id_rusak' => $id,
            'ruangan_count' => count($daftarRuangan),
            'current_ruangan' => $kerusakan->barang->lokasi ?? 'N/A',
            'current_jenis' => $kerusakan->id_jenis ?? 'N/A'
        ]);

        return view('kerusakan.edit', compact('kerusakan', 'daftarRuangan', 'currentUser'));
    }

    /**
     * ========================================
     * UPDATE - UPDATE DATA KERUSAKAN
     * ========================================
     */
    public function update(Request $request, string $id)
    {
        $kerusakan = Kerusakan::findOrFail($id);

        Log::info('🔄 [UPDATE] Request data:', $request->all());

        $validated = $request->validate([
            'id_barang'         => 'required|exists:barang,id_barang',
            'nip'               => 'required|string|max:50',
            'nama'              => 'nullable|string|max:255',
            'bidang'            => 'nullable|string|max:255',
            'tanggal_lapor'     => 'required|date',
            'deskripsi_rusak'   => 'required|string',
            'gambar'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update id_jenis dari barang yang dipilih
        $barang = Barang::find($validated['id_barang']);
        if ($barang) {
            $validated['id_jenis'] = $barang->id_jenis;
        }

        $validated['tgl_lapor'] = $validated['tanggal_lapor'];
        unset($validated['tanggal_lapor']);

        // Upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($kerusakan->gambar && file_exists(public_path('uploads/kerusakan/' . $kerusakan->gambar))) {
                unlink(public_path('uploads/kerusakan/' . $kerusakan->gambar));
            }

            $uploadPath = public_path('uploads/kerusakan');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $validated['gambar'] = $filename;
        }

        $kerusakan->update($validated);

        Log::info('✅ [UPDATE] Kerusakan updated:', ['id' => $id]);

        return redirect()->route('kerusakan.index')
            ->with('success', 'Data kerusakan berhasil diperbarui');
    }

    /**
     * ========================================
     * DESTROY - HAPUS KERUSAKAN
     * ========================================
     */
    public function destroy(string $id)
    {
        $kerusakan = Kerusakan::findOrFail($id);

        // Hapus gambar
        if ($kerusakan->gambar && file_exists(public_path('uploads/kerusakan/' . $kerusakan->gambar))) {
            unlink(public_path('uploads/kerusakan/' . $kerusakan->gambar));
        }

        $kerusakan->delete();

        Log::info('✅ [DELETE] Kerusakan deleted:', ['id' => $id]);

        return redirect()->route('kerusakan.index')
            ->with('success', 'Data kerusakan berhasil dihapus');
    }

    /**
     * ========================================
     * SHOW - DETAIL KERUSAKAN
     * ========================================
     */
    public function show(string $id)
    {
        $kerusakan = Kerusakan::with(['pegawai', 'barang'])
            ->findOrFail($id);

        return view('kerusakan.show', compact('kerusakan'));
    }

    /**
     * ========================================
     * ✅ API 1: GET JENIS BARANG BY RUANGAN
     * Ambil id_jenis UNIK dari tabel BARANG berdasarkan lokasi
     * ========================================
     */
    public function getJenisBarangByRuangan($ruangan)
    {
        try {
            Log::info('🔍 [API-JENIS] Called with ruangan:', ['ruangan' => $ruangan]);
            
            if (!$ruangan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter ruangan diperlukan',
                    'data' => []
                ], 400);
            }

            // ✅ STEP 1: Ambil id_jenis UNIK dari tabel BARANG berdasarkan lokasi
            $jenisList = DB::table('barang')
                ->where('lokasi', $ruangan)
                ->whereNotNull('id_jenis')
                ->where('id_jenis', '!=', '')
                ->where('id_jenis', '!=', '-')
                ->select('id_jenis')
                ->distinct()
                ->get()
                ->map(function($item) {
                    return [
                        'id_jenis' => $item->id_jenis,
                        'nm_jenis' => $item->id_jenis // Karena id_jenis sudah berisi nama jenis
                    ];
                })
                ->sortBy('nm_jenis')
                ->values();

            Log::info('✅ [API-JENIS] Jenis list retrieved:', [
                'ruangan' => $ruangan,
                'count' => $jenisList->count(),
                'data' => $jenisList->toArray()
            ]);

            return response()->json([
                'success' => true,
                'data' => $jenisList,
                'debug' => [
                    'ruangan' => $ruangan,
                    'total_jenis' => $jenisList->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ [API-JENIS] Error:', [
                'ruangan' => $ruangan ?? 'null',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data jenis barang: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * ========================================
     * ✅ API 2: GET BARANG BY RUANGAN & JENIS
     * Ambil barang berdasarkan lokasi DAN id_jenis
     * ========================================
     */
    public function getBarangByRuanganDanJenis(Request $request)
    {
        try {
            $ruangan = $request->get('ruangan');
            $jenisId = $request->get('jenis_id');
            
            Log::info('🔍 [API-BARANG] Called with params:', [
                'ruangan' => $ruangan,
                'jenis_id' => $jenisId
            ]);
            
            if (!$ruangan || !$jenisId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter ruangan dan jenis_id diperlukan',
                    'data' => []
                ], 400);
            }

            // ✅ Query barang berdasarkan ruangan DAN jenis
            $barangList = DB::table('barang')
                ->where('lokasi', $ruangan)
                ->where('id_jenis', $jenisId)
                ->select(
                    'id_barang',
                    'nama_barang',
                    'merk',
                    'pemegang',
                    'lokasi',
                    'NIB',
                    'serial_number',
                    'id_jenis'
                )
                ->orderByRaw('COALESCE(pemegang, "") ASC')
                ->orderBy('merk', 'asc')
                ->orderBy('nama_barang', 'asc')
                ->get();

            Log::info('✅ [API-BARANG] Found barang:', [
                'ruangan' => $ruangan,
                'jenis_id' => $jenisId,
                'count' => $barangList->count(),
                'sample' => $barangList->first()
            ]);

            // ✅ Format data untuk frontend dengan pemegang
            $formattedList = $barangList->map(function($item) {
                $displayParts = [];
                
                // 1. Pemegang (jika ada) - PRIORITAS PERTAMA
                if (!empty($item->pemegang) && trim($item->pemegang) !== '-') {
                    $displayParts[] = '👤 ' . trim($item->pemegang);
                }
                
                // 2. Nama/Merk barang
                $namaBarang = $item->merk ?? $item->nama_barang ?? 'Barang ' . $item->id_barang;
                $displayParts[] = $namaBarang;
                
                // 3. Serial Number (jika ada)
                if (!empty($item->serial_number) && trim($item->serial_number) !== '-') {
                    $displayParts[] = 'SN: ' . $item->serial_number;
                }
                
                // 4. NIB (jika ada)
                if (!empty($item->NIB) && $item->NIB != '-' && $item->NIB != '0') {
                    $displayParts[] = 'NIB: ' . $item->NIB;
                }
                
                // 5. Lokasi
                if (!empty($item->lokasi) && trim($item->lokasi) !== '-') {
                    $displayParts[] = '📍 ' . $item->lokasi;
                }
                
                return [
                    'id_barang' => $item->id_barang,
                    'nama_barang' => $item->nama_barang,
                    'merk' => $item->merk,
                    'pemegang' => $item->pemegang ?? null,
                    'lokasi' => $item->lokasi ?? 'Lainnya',
                    'nib' => $item->NIB ?? null,
                    'serial_number' => $item->serial_number ?? null,
                    'id_jenis' => $item->id_jenis,
                    'display_text' => implode(' | ', $displayParts)
                ];
            });

            return response()->json($formattedList);

        } catch (\Exception $e) {
            Log::error('❌ [API-BARANG] Error:', [
                'ruangan' => $ruangan ?? 'null',
                'jenis_id' => $jenisId ?? 'null',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data barang: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * ========================================
     * REPORT - VIEW UNTUK PRINT
     * ========================================
     */
    public function report($id)
    {
        $kerusakan = Kerusakan::with(['pegawai', 'barang'])
            ->findOrFail($id);

        return view('kerusakan.report', compact('kerusakan'));
    }

    /**
     * ========================================
     * UNDUH - DOWNLOAD PDF
     * ========================================
     */
    public function unduh($id)
    {
        $kerusakan = Kerusakan::with(['pegawai', 'barang'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('kerusakan.unduh', compact('kerusakan'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Laporan_Kerusakan_' . $kerusakan->id_rusak . '.pdf');
    }

    /**
     * ========================================
     * EXPORT EXCEL
     * ========================================
     */
    public function exportExcel(Request $request)
    {
        try {
            $query = Kerusakan::with(['pegawai', 'barang']);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('level')) {
                $query->where('level', $request->level);
            }

            if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
                $query->whereBetween('tgl_lapor', [
                    $request->dari_tanggal,
                    $request->sampai_tanggal
                ]);
            }

            $data = $query->orderBy('tgl_lapor', 'desc')->get();

            $filename = 'Laporan_Kerusakan_' . date('Y-m-d_His') . '.csv';
            $handle = fopen('php://output', 'w');
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'NO', 'ID RUSAK', 'TGL LAPOR', 'JAM LAPOR', 'NIP PELAPOR',
                'NAMA PELAPOR', 'UNIT KERJA', 'ID BARANG', 'NIB', 'JENIS BARANG',
                'MERK/NAMA BARANG', 'LOKASI BARANG', 'PEMEGANG', 'DESKRIPSI KERUSAKAN',
                'LEVEL KERUSAKAN', 'STATUS', 'PETUGAS PENERIMA', 'PETUGAS PERBAIKAN',
                'TGL SELESAI', 'LAMA PERBAIKAN (HARI)'
            ]);

            $no = 1;
            foreach ($data as $item) {
                $nib = '-';
                if ($item->barang) {
                    $nib = $item->barang->NIB ?? $item->barang->nib ?? '-';
                }

                $jenisBarang = $item->id_jenis ?? '-'; // Ambil dari kolom id_jenis di kerusakan

                $merk = $item->barang->merk ?? $item->barang->nama_barang ?? '-';
                $lokasi = $item->barang->lokasi ?? $item->bidang ?? '-';
                $pemegang = $item->barang->pemegang ?? '-';

                $tglLapor = $item->tgl_lapor ? \Carbon\Carbon::parse($item->tgl_lapor) : null;
                $tanggal = $tglLapor ? $tglLapor->format('d-m-Y') : '-';
                $jam = $tglLapor ? $tglLapor->format('H:i') : '-';

                $lamaPerbaikan = '-';
                if ($item->tgl_lapor && $item->tgl_selesai) {
                    $start = \Carbon\Carbon::parse($item->tgl_lapor);
                    $end = \Carbon\Carbon::parse($item->tgl_selesai);
                    $lamaPerbaikan = $start->diffInDays($end) . ' hari';
                }

                fputcsv($handle, [
                    $no++,
                    $item->id_rusak,
                    $tanggal,
                    $jam,
                    $item->nip,
                    $item->nama ?? '-',
                    $item->bidang ?? '-',
                    $item->id_barang,
                    $nib,
                    $jenisBarang,
                    $merk,
                    $lokasi,
                    $pemegang,
                    $item->deskripsi_rusak ?? '-',
                    $item->level ? strtoupper($item->level) : '-',
                    strtoupper($item->status),
                    $item->petugas_penerima ?? '-',
                    $item->petugas_perbaikan ?? '-',
                    $item->tgl_selesai ? \Carbon\Carbon::parse($item->tgl_selesai)->format('d-m-Y') : '-',
                    $lamaPerbaikan
                ]);
            }

            fclose($handle);
            exit;

        } catch (\Exception $e) {
            Log::error('❌ [EXPORT] Error:', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    /**
     * ========================================
     * UPDATE STATUS
     * ========================================
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $kerusakan = Kerusakan::findOrFail($id);
            
            $validated = $request->validate([
                'status' => 'required|in:diajukan,proses_perbaikan,selesai',
                'level' => 'nullable|in:ringan,sedang,berat',
                'petugas_perbaikan' => 'nullable|string|max:255',
                'tgl_selesai' => 'nullable|date'
            ]);

            $kerusakan->update($validated);

            Log::info('✅ [STATUS] Updated:', ['id' => $id, 'status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'data' => $kerusakan
            ]);

        } catch (\Exception $e) {
            Log::error('❌ [STATUS] Error:', ['message' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }
}