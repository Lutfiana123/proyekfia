<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Gangguan;
use App\Models\Barang;

class GangguanController extends Controller
{
    /**
     * ===============================================
     * INDEX - Tampil Daftar Gangguan
     * ===============================================
     */
    public function index(Request $request)
    {
        try {
            Log::info('🔵 [GANGGUAN] Accessing index page');

            $query = Gangguan::query();

            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
                Log::info('🔍 [GANGGUAN] Filter by status: ' . $request->status);
            }

            // Filter berdasarkan jenis laporan
            if ($request->filled('jenis_laporan')) {
                $query->where('jenis_laporan', $request->jenis_laporan);
                Log::info('🔍 [GANGGUAN] Filter by jenis_laporan: ' . $request->jenis_laporan);
            }

            // Filter berdasarkan prioritas
            if ($request->filled('prioritas')) {
                $query->where('prioritas', $request->prioritas);
                Log::info('🔍 [GANGGUAN] Filter by prioritas: ' . $request->prioritas);
            }

            // Search
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('id_gangguan', 'like', "%{$searchTerm}%")
                      ->orWhere('nama', 'like', "%{$searchTerm}%")
                      ->orWhere('nip', 'like', "%{$searchTerm}%")
                      ->orWhere('unit_kerja', 'like', "%{$searchTerm}%")
                      ->orWhere('deskripsi_gangguan', 'like', "%{$searchTerm}%")
                      ->orWhere('deskripsi_setting', 'like', "%{$searchTerm}%")
                      ->orWhere('deskripsi_perangkat', 'like', "%{$searchTerm}%");
                });
                Log::info('🔍 [GANGGUAN] Search term: ' . $searchTerm);
            }

            // Filter tanggal
            if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
                $query->whereBetween('tanggal_lapor', [
                    $request->dari_tanggal,
                    $request->sampai_tanggal
                ]);
                Log::info('🔍 [GANGGUAN] Filter by date range: ' . $request->dari_tanggal . ' to ' . $request->sampai_tanggal);
            }

            $gangguan = $query->orderBy('tanggal_lapor', 'desc')->paginate(10);

            // Hitung statistik
            $total = Gangguan::count();
            $pending = Gangguan::where('status', 'diajukan')->count();
            $proses = Gangguan::where('status', 'proses_perbaikan')->count();
            $selesai = Gangguan::where('status', 'selesai')->count();

            Log::info('📊 [GANGGUAN] Stats - Total: ' . $total . ', Pending: ' . $pending . ', Proses: ' . $proses . ', Selesai: ' . $selesai);

            return view('gangguan.index', compact('gangguan', 'total', 'pending', 'proses', 'selesai'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error in index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat data gangguan: ' . $e->getMessage());
        }
    }

    /**
     * ===============================================
     * CREATE - Tampil Form Buat Gangguan Baru
     * ===============================================
     */
    public function create()
    {
        try {
            Log::info('🔵 [GANGGUAN] Accessing create form');

            // Cek autentikasi
            if (!session('is_logged_in')) {
                Log::warning('⚠️ [GANGGUAN] User not authenticated');
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
            }

            // Data user saat ini
            $currentUser = (object) [
                'nip' => session('nip'),
                'nama' => session('nama'),
                'niplama' => session('nip'),
                'unitkerja' => session('bidang') ?? session('unit_kerja')
            ];

            Log::info('👤 [GANGGUAN] Current user:', (array)$currentUser);

            // Get daftar ruangan dari Model Gangguan (yang ambil dari tabel Barang)
            $daftarRuangan = Gangguan::getDaftarRuangan();

            Log::info('🏢 [GANGGUAN] Daftar ruangan found: ' . count($daftarRuangan));

            Log::info('✅ [GANGGUAN] Create form data prepared successfully');

            return view('gangguan.create', compact('currentUser', 'daftarRuangan'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error in create form: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gagal memuat form: ' . $e->getMessage());
        }
    }

    /**
     * ===============================================
     * STORE - Simpan Gangguan Baru
     * ===============================================
     */
    public function store(Request $request)
    {
        try {
            Log::info('=== 🟢 [GANGGUAN] STORE PROCESS START ===');
            Log::info('📝 [GANGGUAN] Store request data:', $request->all());

            // Validasi dasar
            $rules = [
                'nama' => 'required|string|max:100',
                'nip' => 'required|string|max:50',
                'unit_kerja' => 'required|string|max:150',
                'jenis_laporan' => 'required|in:gangguan_jaringan,setting_jaringan,gangguan_perangkat',
                'file_lampiran' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            ];

            Log::info('📋 [GANGGUAN] Validation rules set for jenis_laporan: ' . $request->jenis_laporan);

            // Validasi spesifik berdasarkan jenis
            if ($request->jenis_laporan === 'gangguan_jaringan') {
                $rules['deskripsi_gangguan'] = 'required|string|min:10';
                $rules['lokasi_ruangan_jaringan'] = 'required|string';
                $rules['id_jenis_barang_jaringan'] = 'required|string';
                $rules['id_barang_jaringan'] = 'required|string|exists:barang,id_barang';
                Log::info('🔧 [GANGGUAN] Added validation for gangguan_jaringan');
            } elseif ($request->jenis_laporan === 'setting_jaringan') {
                $rules['deskripsi_setting'] = 'required|string|min:10';
                $rules['lokasi_setting'] = 'nullable|string';
                $rules['jumlah_perangkat'] = 'nullable|integer|min:1';
                $rules['tanggal_penggunaan'] = 'nullable|date';
                $rules['tanggal_permintaan'] = 'nullable|date';
                Log::info('🔧 [GANGGUAN] Added validation for setting_jaringan');
            } elseif ($request->jenis_laporan === 'gangguan_perangkat') {
                $rules['deskripsi_perangkat'] = 'required|string|min:10';
                $rules['lokasi_ruangan_perangkat'] = 'required|string';
                $rules['id_jenis_barang_perangkat'] = 'required|string';
                $rules['id_barang_perangkat'] = 'required|string|exists:barang,id_barang';
                Log::info('🔧 [GANGGUAN] Added validation for gangguan_perangkat');
            }

            $validated = $request->validate($rules);
            Log::info('✅ [GANGGUAN] Validation passed');

            // Siapkan data dasar - ID akan di-generate otomatis oleh model
            $data = [
                'nip' => $request->nip,
                'nama' => $request->nama,
                'unit_kerja' => $request->unit_kerja,
                'jenis_laporan' => $request->jenis_laporan,
                'tanggal_lapor' => $request->tanggal_lapor ?? now()->format('Y-m-d H:i:s'),
                'status' => 'diajukan',
                'prioritas' => 'Normal',
            ];

            Log::info('📦 [GANGGUAN] Base data prepared');

            // Mapping data berdasarkan jenis laporan
            if ($request->jenis_laporan === 'gangguan_jaringan') {
                $data['deskripsi_gangguan'] = $request->deskripsi_gangguan;
                $data['pilih_perangkat'] = $request->pilih_perangkat;
                $data['id_jenis_barang'] = $request->id_jenis_barang_jaringan;
                $data['id_barang'] = $request->id_barang_jaringan;
                
                // Simpan lokasi di data_tambahan sebagai array (akan auto-encode oleh mutator)
                $data['data_tambahan'] = [
                    'lokasi_ruangan' => $request->lokasi_ruangan_jaringan,
                    'jenis_laporan' => 'gangguan_jaringan'
                ];
                
                Log::info('✅ [GANGGUAN] Gangguan Jaringan data mapped', [
                    'id_jenis_barang' => $request->id_jenis_barang_jaringan,
                    'id_barang' => $request->id_barang_jaringan,
                    'lokasi' => $request->lokasi_ruangan_jaringan
                ]);
                
            } elseif ($request->jenis_laporan === 'setting_jaringan') {
                $data['deskripsi_setting'] = $request->deskripsi_setting;
                $data['lokasi_setting'] = $request->lokasi_setting;
                $data['jumlah_perangkat'] = $request->jumlah_perangkat;
                $data['tanggal_penggunaan'] = $request->tanggal_penggunaan;
                $data['tanggal_permintaan'] = $request->tanggal_permintaan ?? now()->format('Y-m-d');
                
                Log::info('✅ [GANGGUAN] Setting Jaringan data mapped');
                
            } elseif ($request->jenis_laporan === 'gangguan_perangkat') {
                $data['deskripsi_perangkat'] = $request->deskripsi_perangkat;
                $data['id_jenis_barang'] = $request->id_jenis_barang_perangkat;
                $data['id_barang'] = $request->id_barang_perangkat;
                
                // Simpan lokasi di data_tambahan sebagai array
                $data['data_tambahan'] = [
                    'lokasi_ruangan' => $request->lokasi_ruangan_perangkat,
                    'jenis_laporan' => 'gangguan_perangkat'
                ];
                
                Log::info('✅ [GANGGUAN] Gangguan Perangkat data mapped', [
                    'id_jenis_barang' => $request->id_jenis_barang_perangkat,
                    'id_barang' => $request->id_barang_perangkat,
                    'lokasi' => $request->lokasi_ruangan_perangkat
                ]);
            }

            // Upload file jika ada
            if ($request->hasFile('file_lampiran')) {
                try {
                    $file = $request->file('file_lampiran');
                    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-\.]/', '_', $file->getClientOriginalName());
                    $path = $file->storeAs('gangguan', $filename, 'public');
                    $data['file_lampiran'] = $path;
                    Log::info('✅ [GANGGUAN] File uploaded: ' . $path);
                } catch (\Exception $e) {
                    Log::error('❌ [GANGGUAN] File upload error: ' . $e->getMessage());
                }
            }

            Log::info('💾 [GANGGUAN] Final data to save:', $data);

            // Simpan ke database - ID akan di-generate otomatis oleh model
            $gangguan = Gangguan::create($data);

            Log::info('🎉 [GANGGUAN] SUCCESS: Gangguan created with ID ' . $gangguan->id_gangguan);

            return redirect()->route('gangguan.index')
                ->with('success', '✅ Laporan gangguan berhasil dibuat: ' . $gangguan->id_gangguan);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ [GANGGUAN] Validation Error:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Validasi gagal. Periksa kembali form Anda.');
            
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Store Error: ' . $e->getMessage());
            Log::error('📝 [GANGGUAN] Stack Trace: ' . $e->getTraceAsString());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan laporan: ' . $e->getMessage());
        }
    }

    /**
     * ===============================================
     * ✅ API 1: GET JENIS BARANG BY RUANGAN
     * AMBIL DARI id_jenis DI TABEL BARANG
     * ===============================================
     */
    public function getJenisByRuangan($ruangan)
    {
        try {
            $ruangan = urldecode($ruangan);
            Log::info('🔵 [API-JENIS] Called with ruangan: ' . $ruangan);

            if (!$ruangan || $ruangan === '') {
                Log::error('❌ [API-JENIS] Ruangan parameter is empty');
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter ruangan diperlukan',
                    'data' => []
                ], 400);
            }

            // ✅ Gunakan static method dari Model Gangguan
            $jenisList = Gangguan::getJenisByRuangan($ruangan);

            Log::info('✅ [API-JENIS] Jenis list retrieved:', [
                'ruangan' => $ruangan,
                'count' => $jenisList->count(),
                'sample' => $jenisList->first()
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
     * ===============================================
     * ✅ API 2: GET BARANG BY RUANGAN & JENIS
     * Ambil barang berdasarkan lokasi DAN id_jenis
     * ===============================================
     */
    public function getBarangByRuanganJenis(Request $request)
    {
        try {
            $ruangan = $request->get('ruangan');
            $jenisId = $request->get('jenis_id');
            
            Log::info('🔵 [API-BARANG] Called with params:', [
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

            // ✅ Gunakan static method dari Model Gangguan
            $barangList = Gangguan::getBarangByRuanganDanJenis($ruangan, $jenisId);

            Log::info('✅ [API-BARANG] Found barang:', [
                'ruangan' => $ruangan,
                'jenis_id' => $jenisId,
                'count' => $barangList->count(),
                'sample' => $barangList->first()
            ]);

            return response()->json($barangList);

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
     * ===============================================
     * EDIT - Tampil Form Edit Gangguan
     * ===============================================
     */
    public function edit($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Editing gangguan: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);

            $currentUser = (object) [
                'nip' => session('nip'),
                'nama' => session('nama'),
                'niplama' => session('nip'),
                'unitkerja' => session('bidang') ?? session('unit_kerja')
            ];

            // Get daftar ruangan
            $daftarRuangan = Gangguan::getDaftarRuangan();

            Log::info('✅ [GANGGUAN] Edit form loaded for ID: ' . $id);

            return view('gangguan.edit', compact('gangguan', 'currentUser', 'daftarRuangan'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error editing gangguan: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gangguan tidak ditemukan');
        }
    }

    /**
     * ===============================================
     * UPDATE - Update Gangguan
     * ===============================================
     */
    public function update(Request $request, $id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Updating gangguan: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);

            // Validasi dasar
            $rules = [
                'nama' => 'required|string|max:100',
                'nip' => 'required|string|max:50',
                'unit_kerja' => 'required|string|max:150',
                'catatan_admin' => 'nullable|string',
                'solusi' => 'nullable|string',
                'tanggal_selesai' => 'nullable|date',
                'file_lampiran' => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            ];

            // Validasi spesifik berdasarkan jenis
            if ($gangguan->jenis_laporan == 'gangguan_jaringan') {
                $rules['deskripsi_gangguan'] = 'required|string|min:10';
                $rules['lokasi_ruangan_jaringan'] = 'required|string';
                $rules['id_jenis_barang_jaringan'] = 'required|string';
                $rules['id_barang_jaringan'] = 'required|string|exists:barang,id_barang';
            } elseif ($gangguan->jenis_laporan == 'setting_jaringan') {
                $rules['deskripsi_setting'] = 'required|string|min:10';
                $rules['lokasi_setting'] = 'nullable|string';
                $rules['jumlah_perangkat'] = 'nullable|integer|min:1';
                $rules['tanggal_penggunaan'] = 'nullable|date';
                $rules['tanggal_permintaan'] = 'nullable|date';
            } elseif ($gangguan->jenis_laporan == 'gangguan_perangkat') {
                $rules['deskripsi_perangkat'] = 'required|string|min:10';
                $rules['lokasi_ruangan_perangkat'] = 'required|string';
                $rules['id_jenis_barang_perangkat'] = 'required|string';
                $rules['id_barang_perangkat'] = 'required|string|exists:barang,id_barang';
            }

            $validated = $request->validate($rules);

            // Update data berdasarkan jenis laporan
            if ($gangguan->jenis_laporan == 'gangguan_jaringan') {
                $validated['deskripsi_gangguan'] = $request->deskripsi_gangguan;
                $validated['pilih_perangkat'] = $request->pilih_perangkat;
                $validated['id_jenis_barang'] = $request->id_jenis_barang_jaringan;
                $validated['id_barang'] = $request->id_barang_jaringan;
                
                // Update lokasi di data_tambahan (akan auto-encode oleh mutator)
                $validated['data_tambahan'] = [
                    'lokasi_ruangan' => $request->lokasi_ruangan_jaringan,
                    'jenis_laporan' => 'gangguan_jaringan'
                ];
                
            } elseif ($gangguan->jenis_laporan == 'setting_jaringan') {
                $validated['deskripsi_setting'] = $request->deskripsi_setting;
                $validated['lokasi_setting'] = $request->lokasi_setting;
                $validated['jumlah_perangkat'] = $request->jumlah_perangkat;
                $validated['tanggal_penggunaan'] = $request->tanggal_penggunaan;
                $validated['tanggal_permintaan'] = $request->tanggal_permintaan;
                
            } elseif ($gangguan->jenis_laporan == 'gangguan_perangkat') {
                $validated['deskripsi_perangkat'] = $request->deskripsi_perangkat;
                $validated['id_jenis_barang'] = $request->id_jenis_barang_perangkat;
                $validated['id_barang'] = $request->id_barang_perangkat;
                
                // Update lokasi di data_tambahan
                $validated['data_tambahan'] = [
                    'lokasi_ruangan' => $request->lokasi_ruangan_perangkat,
                    'jenis_laporan' => 'gangguan_perangkat'
                ];
            }

            // Handle file upload
            if ($request->hasFile('file_lampiran')) {
                // Hapus file lama jika ada
                if ($gangguan->file_lampiran && Storage::disk('public')->exists($gangguan->file_lampiran)) {
                    Storage::disk('public')->delete($gangguan->file_lampiran);
                }

                $file = $request->file('file_lampiran');
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-\.]/', '_', $file->getClientOriginalName());
                $path = $file->storeAs('gangguan', $filename, 'public');
                $validated['file_lampiran'] = $path;
                
                Log::info('✅ [GANGGUAN] File updated: ' . $path);
            }

            $gangguan->update($validated);

            Log::info('✅ [GANGGUAN] Gangguan updated successfully: ' . $id);

            return redirect()->route('gangguan.index')
                ->with('success', 'Data gangguan berhasil diupdate');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ [GANGGUAN] Validation Error in update:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Validasi gagal. Periksa kembali form Anda.');
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error updating gangguan: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data');
        }
    }

    /**
     * ===============================================
     * SHOW - Tampil Detail Gangguan
     * ===============================================
     */
    public function show($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Showing gangguan detail: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);

            return view('gangguan.show', compact('gangguan'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error showing gangguan: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gangguan tidak ditemukan');
        }
    }

    /**
     * ===============================================
     * DESTROY - Hapus Gangguan
     * ===============================================
     */
    public function destroy($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Deleting gangguan: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);

            // Hapus file jika ada
            if ($gangguan->file_lampiran && Storage::disk('public')->exists($gangguan->file_lampiran)) {
                Storage::disk('public')->delete($gangguan->file_lampiran);
            }

            $gangguan->delete();

            Log::info('✅ [GANGGUAN] Gangguan deleted: ' . $id);

            return redirect()->route('gangguan.index')
                ->with('success', 'Laporan gangguan berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error deleting gangguan: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gagal menghapus laporan');
        }
    }

    /**
     * ===============================================
     * UPDATE STATUS - Update Status Gangguan
     * ===============================================
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Updating status for: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);

            $validated = $request->validate([
                'status' => 'required|in:diajukan,proses_perbaikan,selesai',
                'prioritas' => 'nullable|in:Normal,Tinggi,Urgent',
                'catatan_admin' => 'nullable|string',
                'solusi' => 'nullable|string'
            ]);

            if ($validated['status'] == 'selesai') {
                $validated['tanggal_selesai'] = now()->format('Y-m-d H:i:s');
            }

            $gangguan->update($validated);

            Log::info('✅ [GANGGUAN] Status updated for: ' . $id);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diupdate',
                'data' => $gangguan
            ]);
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error updating status: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ===============================================
     * REPORT - Tampil Report untuk Print
     * ===============================================
     */
    public function report($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Generating report for: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);
            
            Log::info('✅ [GANGGUAN] Report loaded for: ' . $id);
            
            return view('gangguan.report', compact('gangguan'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error generating report: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gangguan tidak ditemukan');
        }
    }

    /**
     * ===============================================
     * UNDUH - Download PDF
     * ===============================================
     */
    public function unduh($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Generating PDF for gangguan ID: ' . $id);

            $gangguan = Gangguan::findOrFail($id);

            $pdf = Pdf::loadView('gangguan.unduh', compact('gangguan'));
            $pdf->setPaper('A4', 'portrait');

                        $filename = 'Laporan_Gangguan_' . $gangguan->id_gangguan . '.pdf';

            Log::info('✅ [GANGGUAN] PDF generated successfully: ' . $filename);

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error generating PDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengunduh PDF: ' . $e->getMessage());
        }
    }

    /**
     * ===============================================
     * CETAK - Print View
     * ===============================================
     */
    public function cetak($id)
    {
        try {
            Log::info('🔵 [GANGGUAN] Generating print view for: ' . $id);
            
            $gangguan = Gangguan::findOrFail($id);
            
            return view('gangguan.cetak', compact('gangguan'));
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error generating print view: ' . $e->getMessage());
            return redirect()->route('gangguan.index')->with('error', 'Gangguan tidak ditemukan');
        }
    }

    /**
     * ===============================================
     * EXPORT EXCEL - Export data to Excel
     * ===============================================
     */
    public function exportExcel(Request $request)
    {
        try {
            Log::info('🔵 [GANGGUAN] Exporting gangguan to Excel');

            $query = Gangguan::query();

            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan jenis laporan
            if ($request->filled('jenis_laporan')) {
                $query->where('jenis_laporan', $request->jenis_laporan);
            }

            // Filter tanggal
            if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
                $query->whereBetween('tanggal_lapor', [
                    $request->dari_tanggal,
                    $request->sampai_tanggal
                ]);
            }

            $data = $query->orderBy('tanggal_lapor', 'desc')->get();

            $filename = 'Laporan_Gangguan_' . date('Y-m-d_His') . '.csv';
            $handle = fopen('php://output', 'w');
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            // BOM untuk UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($handle, [
                'NO', 'ID GANGGUAN', 'TANGGAL LAPOR', 'JAM LAPOR', 'JENIS LAPORAN',
                'NIP PELAPOR', 'NAMA PELAPOR', 'UNIT KERJA', 'DESKRIPSI', 
                'STATUS', 'PRIORITAS', 'TANGGAL SELESAI', 'CATATAN ADMIN', 'SOLUSI'
            ]);

            $no = 1;
            foreach ($data as $item) {
                // Tentukan deskripsi berdasarkan jenis laporan
                $deskripsi = $item->deskripsi_lengkap;

                $tglLapor = $item->tanggal_lapor ? \Carbon\Carbon::parse($item->tanggal_lapor) : null;
                $tanggal = $tglLapor ? $tglLapor->format('d-m-Y') : '-';
                $jam = $tglLapor ? $tglLapor->format('H:i') : '-';

                $tglSelesai = $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') : '-';

                fputcsv($handle, [
                    $no++,
                    $item->id_gangguan,
                    $tanggal,
                    $jam,
                    $item->jenis_laporan_label,
                    $item->nip,
                    $item->nama,
                    $item->unit_kerja,
                    $deskripsi,
                    $item->status_label,
                    $item->prioritas,
                    $tglSelesai,
                    $item->catatan_admin ?? '-',
                    $item->solusi ?? '-'
                ]);
            }

            fclose($handle);
            exit;

        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error exporting Excel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    /**
     * ===============================================
     * GET STATS - Get statistics for dashboard
     * ===============================================
     */
    public function getStats()
    {
        try {
            $total = Gangguan::count();
            $pending = Gangguan::where('status', 'diajukan')->count();
            $proses = Gangguan::where('status', 'proses_perbaikan')->count();
            $selesai = Gangguan::where('status', 'selesai')->count();

            // Stats by jenis laporan
            $jenisStats = Gangguan::select('jenis_laporan', DB::raw('count(*) as total'))
                ->groupBy('jenis_laporan')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'pending' => $pending,
                    'proses' => $proses,
                    'selesai' => $selesai,
                    'jenis_stats' => $jenisStats
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('❌ [GANGGUAN] Error getting stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Gagal mengambil statistik'
            ], 500);
        }
    }
}