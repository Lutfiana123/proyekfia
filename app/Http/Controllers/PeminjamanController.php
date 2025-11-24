<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Peminjaman;
use App\Models\Pegawai;
use App\Models\Barang;
use App\Models\JenisBarang;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * ========================================
     * HELPER METHODS
     * ========================================
     */
    
    private function generateIdPinjam()
    {
        $lastPinjam = Peminjaman::where('id_pinjam', 'like', 'PNJ-%')
            ->orderBy('id_pinjam', 'desc')
            ->first();

        if (!$lastPinjam || !$lastPinjam->id_pinjam) {
            return 'PNJ-001';
        }

        $lastNumber = (int) substr($lastPinjam->id_pinjam, 4);
        $newNumber = $lastNumber + 1;

        return 'PNJ-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    private function getNIB($barang)
    {
        if (!$barang) return '-';

        $nib = $barang->NIB 
            ?? $barang->nib 
            ?? $barang->kode_barang 
            ?? $barang->no_inventaris 
            ?? '-';

        if ($nib === '-' && !empty($barang->id_barang)) {
            try {
                $barangData = DB::table('barang')
                    ->where('id_barang', $barang->id_barang)
                    ->first();
                
                if ($barangData) {
                    $nib = $barangData->NIB 
                        ?? $barangData->nib 
                        ?? $barangData->kode_barang 
                        ?? '-';
                }
            } catch (\Exception $e) {
                Log::error('Error getting NIB: ' . $e->getMessage());
            }
        }

        return $nib;
    }

    private function getLokasi($barang, $peminjaman = null)
    {
        if (!$barang) {
            return $peminjaman->unit_kerja ?? $peminjaman->bidang ?? '-';
        }

        return $barang->lokasi 
            ?? $barang->ruangan 
            ?? $barang->pemegang 
            ?? $peminjaman->unit_kerja 
            ?? $peminjaman->bidang 
            ?? '-';
    }

    private function getMerk($barang)
    {
        if (!$barang) return '-';

        return $barang->merk 
            ?? $barang->nama_barang 
            ?? $barang->nama 
            ?? '-';
    }

    /**
     * ========================================
     * CRUD METHODS
     * ========================================
     */

    public function index(Request $request)
    {
        $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('id_pinjam', 'like', "%{$searchTerm}%")
                    ->orWhere('nama', 'like', "%{$searchTerm}%")
                    ->orWhere('nip', 'like', "%{$searchTerm}%")
                    ->orWhere('keperluan', 'like', "%{$searchTerm}%");
            });
        }

        $peminjaman = $query->orderBy('tgl_pinjam', 'desc')->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $currentUser = Auth::user();

        // ✅ AMBIL JENIS BARANG UNIK DARI KOLOM id_jenis DI TABEL BARANG
        $jenisBarangList = DB::table('barang')
            ->select('id_jenis')
            ->whereNotNull('id_jenis')
            ->where('id_jenis', '!=', '')
            ->distinct()
            ->orderBy('id_jenis')
            ->get()
            ->map(function($item) {
                return (object)[
                    'id_jenis' => $item->id_jenis,
                    'nm_jenis' => $item->id_jenis // Nama jenis sama dengan id_jenis
                ];
            });
            
        $allBarang = Barang::select('id_barang', 'merk', 'id_jenis', 'lokasi', 'nama_barang', 'pemegang', 'NIB', 'serial_number')
            ->orderBy('merk')
            ->get();
            
        $pegawai = Pegawai::select('nipbaru as nip', 'nama')
            ->orderBy('nama')
            ->get();

        return view('peminjaman.create', compact('jenisBarangList', 'allBarang', 'pegawai', 'currentUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                => 'required|string|max:255',
            'nip'                 => 'required|string|max:50',
            'bidang'              => 'nullable|string|max:255',
            'id_jenis_barang'     => 'required|string|max:255', // Changed to string
            'id_barang'           => 'required|exists:barang,id_barang',
            'tgl_pinjam'          => 'required|date',
            'tgl_rencana_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan'           => 'required|string',
            'file'                => 'nullable|mimes:jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $validated['id_pinjam'] = $this->generateIdPinjam();
        $validated['status'] = 'Dipinjam';
        $validated['unit_kerja'] = $request->input('bidang');

        if (empty($validated['nama']) && !empty($validated['nip'])) {
            $pegawaiData = DB::table('dash_pegawai')
                ->where('nipbaru', $validated['nip'])
                ->orWhere('niplama', $validated['nip'])
                ->first();
            
            if ($pegawaiData) {
                $validated['nama'] = $pegawaiData->nama;
                if (empty($validated['unit_kerja'])) {
                    $validated['unit_kerja'] = $pegawaiData->unitkerja ?? $pegawaiData->id_unitkerja;
                }
            }
        }

        if ($request->hasFile('file')) {
            $uploadPath = public_path('uploads/peminjaman');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $validated['file_path'] = $filename;
        }

        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil disimpan dengan ID: ' . $validated['id_pinjam']);
    }

    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang'])
            ->findOrFail($id);
        
        $nib = $this->getNIB($peminjaman->barang);
        $lokasi = $this->getLokasi($peminjaman->barang, $peminjaman);
        $merk = $this->getMerk($peminjaman->barang);

        return view('peminjaman.show', compact('peminjaman', 'nib', 'lokasi', 'merk'));
    }

    public function edit(string $id)
    {
        $peminjaman = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang'])
            ->findOrFail($id);
            
        $currentUser = Auth::user();

        // ✅ AMBIL JENIS BARANG UNIK DARI KOLOM id_jenis
        $jenisBarangList = DB::table('barang')
            ->select('id_jenis')
            ->whereNotNull('id_jenis')
            ->where('id_jenis', '!=', '')
            ->distinct()
            ->orderBy('id_jenis')
            ->get()
            ->map(function($item) {
                return (object)[
                    'id_jenis' => $item->id_jenis,
                    'nm_jenis' => $item->id_jenis
                ];
            });
            
        $allBarang = Barang::select('id_barang', 'merk', 'id_jenis', 'lokasi', 'nama_barang', 'pemegang', 'NIB', 'serial_number')
            ->orderBy('merk')
            ->get();
            
        $pegawai = Pegawai::select('nipbaru as nip', 'nama')
            ->orderBy('nama')
            ->get();

        $nib = $this->getNIB($peminjaman->barang);
        $lokasi = $this->getLokasi($peminjaman->barang, $peminjaman);
        $merk = $this->getMerk($peminjaman->barang);

        return view('peminjaman.edit', compact('peminjaman', 'jenisBarangList', 'allBarang', 'pegawai', 'currentUser', 'nib', 'lokasi', 'merk'));
    }

    public function update(Request $request, string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $validated = $request->validate([
            'id_jenis_barang'     => 'required|string|max:255', // Changed to string
            'id_barang'           => 'required|exists:barang,id_barang',
            'nama'                => 'required|string|max:255',
            'nip'                 => 'required|string|max:50',
            'unit_kerja'          => 'nullable|string|max:255',
            'bidang'              => 'nullable|string|max:255',
            'tgl_pinjam'          => 'required|date',
            'tgl_rencana_kembali' => 'required|date',
            'tgl_kembali_aktual'  => 'nullable|date',
            'keperluan'           => 'required|string',
            'status'              => 'required|in:Dipinjam,Dikembalikan',
            'catatan'             => 'nullable|string',
            'file'                => 'nullable|mimes:jpeg,png,pdf,doc,docx|max:5120',
        ]);

        if ($validated['status'] === 'Dikembalikan' && empty($validated['tgl_kembali_aktual'])) {
            $validated['tgl_kembali_aktual'] = now()->format('Y-m-d');
        }

        if ($request->hasFile('file')) {
            if ($peminjaman->file_path && file_exists(public_path('uploads/peminjaman/' . $peminjaman->file_path))) {
                unlink(public_path('uploads/peminjaman/' . $peminjaman->file_path));
            }

            $uploadPath = public_path('uploads/peminjaman');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadPath, $filename);
            $validated['file_path'] = $filename;
        }

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->file_path && file_exists(public_path('uploads/peminjaman/' . $peminjaman->file_path))) {
            unlink(public_path('uploads/peminjaman/' . $peminjaman->file_path));
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }

    /**
     * ========================================
     * ✅ API METHOD - AMBIL BARANG BY id_jenis
     * ========================================
     */
    
    /**
     * Get barang berdasarkan id_jenis (langsung dari kolom id_jenis di tabel barang)
     * Endpoint: GET /peminjaman/api/barang-by-jenis?jenis_id={nama_jenis}
     */
    public function getBarangByJenis(Request $request)
    {
        try {
            // Ambil jenis_id dari query string (ini adalah nama jenis, bukan ID numerik)
            $jenisId = $request->get('jenis_id') ?? $request->get('id_jenis');

            Log::info('🔍 [API] getBarangByJenis called', [
                'jenis_id' => $jenisId,
                'all_params' => $request->all()
            ]);

            // Validasi jenis_id
            if (!$jenisId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID jenis barang diperlukan',
                    'data' => []
                ], 400);
            }

            // ✅ QUERY BARANG LANGSUNG BERDASARKAN KOLOM id_jenis
            $barangList = DB::table('barang')
                ->where('id_jenis', $jenisId)
                ->whereNotNull('id_barang')
                ->select(
                    'id_barang',
                    'merk',
                    'nama_barang',
                    'pemegang',
                    'lokasi',
                    'NIB',
                    'serial_number',
                    'id_jenis',
                    'status',
                    'kode_barang'
                )
                ->orderByRaw('COALESCE(pemegang, "") ASC')
                ->orderBy('merk', 'asc')
                ->orderBy('nama_barang', 'asc')
                ->get()
                ->map(function($item) {
                    // Format display text
                    $displayParts = [];
                    
                    $namaBarang = $item->merk ?? $item->nama_barang ?? 'Barang ' . $item->id_barang;
                    
                    if (!empty($item->pemegang) && trim($item->pemegang) !== '-') {
                        $displayParts[] = '👤 ' . trim($item->pemegang);
                    }
                    
                    $displayParts[] = $namaBarang;
                    
                    if (!empty($item->serial_number) && trim($item->serial_number) !== '-') {
                        $displayParts[] = 'SN: ' . $item->serial_number;
                    }
                    
                    if (!empty($item->NIB) && $item->NIB != '-' && $item->NIB != '0') {
                        $displayParts[] = 'NIB: ' . $item->NIB;
                    }
                    
                    if (!empty($item->lokasi) && trim($item->lokasi) !== '-') {
                        $displayParts[] = '📍 ' . $item->lokasi;
                    }
                    
                    return [
                        'id_barang' => $item->id_barang,
                        'merk' => $item->merk,
                        'nama_barang' => $item->nama_barang,
                        'pemegang' => $item->pemegang,
                        'lokasi' => $item->lokasi,
                        'NIB' => $item->NIB,
                        'serial_number' => $item->serial_number,
                        'id_jenis' => $item->id_jenis,
                        'display_text' => implode(' | ', $displayParts)
                    ];
                });

            Log::info('✅ [API] Found ' . $barangList->count() . ' barang for jenis: ' . $jenisId);

            if ($barangList->isEmpty()) {
                Log::warning('⚠️ [API] No barang found for jenis: ' . $jenisId);
            }

            // Return JSON response
            return response()->json($barangList->toArray(), 200);

        } catch (\Exception $e) {
            Log::error('❌ [API] Error in getBarangByJenis', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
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
     * REPORT & EXPORT METHODS
     * ========================================
     */

    public function report($id)
    {
        $peminjaman = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang'])
            ->findOrFail($id);
        
        $nib = $this->getNIB($peminjaman->barang);
        $lokasi = $this->getLokasi($peminjaman->barang, $peminjaman);
        $merk = $this->getMerk($peminjaman->barang);

        return view('peminjaman.report', compact('peminjaman', 'nib', 'lokasi', 'merk'));
    }

    public function unduh($id)
    {
        $peminjaman = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang'])
            ->findOrFail($id);

        $nib = $this->getNIB($peminjaman->barang);
        $lokasi = $this->getLokasi($peminjaman->barang, $peminjaman);
        $merk = $this->getMerk($peminjaman->barang);

        $bulanSekarang = Carbon::now()->locale('id')->translatedFormat('F');
        $tahunSekarang = Carbon::now()->year;

        $pdf = Pdf::loadView('peminjaman.unduh', compact('peminjaman', 'bulanSekarang', 'tahunSekarang', 'nib', 'lokasi', 'merk'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Peminjaman_' . $peminjaman->id_pinjam . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        try {
            $query = Peminjaman::with(['pegawai', 'pegawaiLama', 'barang']);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('unit_kerja')) {
                $query->where('unit_kerja', $request->unit_kerja);
            }

            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('id_pinjam', 'like', "%{$searchTerm}%")
                        ->orWhere('nama', 'like', "%{$searchTerm}%")
                        ->orWhere('nip', 'like', "%{$searchTerm}%");
                });
            }

            $peminjaman = $query->orderBy('tgl_pinjam', 'desc')->get();

            $csvData = "ID Peminjaman,Nama,NIP,Unit Kerja,Barang,NIB,Lokasi,Tanggal Pinjam,Rencana Kembali,Tanggal Kembali,Status,Keperluan\n";

            foreach ($peminjaman as $item) {
                $nib = $this->getNIB($item->barang);
                $lokasi = $this->getLokasi($item->barang, $item);
                $merk = $this->getMerk($item->barang);
                
                $csvData .= implode(',', [
                    $item->id_pinjam,
                    '"' . $item->nama_lengkap . '"',
                    $item->nip_lengkap,
                    '"' . $item->unit_kerja_lengkap . '"',
                    '"' . $merk . '"',
                    '"' . $nib . '"',
                    '"' . $lokasi . '"',
                    Carbon::parse($item->tgl_pinjam)->format('d/m/Y'),
                    Carbon::parse($item->tgl_rencana_kembali)->format('d/m/Y'),
                    $item->tgl_kembali_aktual ? Carbon::parse($item->tgl_kembali_aktual)->format('d/m/Y') : '-',
                    $item->status,
                    '"' . str_replace(["\n", "\r", '"'], [' ', ' ', '""'], $item->keperluan) . '"'
                ]) . "\n";
            }

            $filename = 'Data_Peminjaman_' . Carbon::now()->format('Y-m-d_His') . '.csv';

            return Response::make($csvData, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            Log::error('Error exporting peminjaman: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengekspor data: ' . $e->getMessage());
        }
    }
}