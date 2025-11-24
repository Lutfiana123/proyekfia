<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Barang extends Model
{
    /**
     * ========================================
     * KONFIGURASI DASAR MODEL
     * ========================================
     */
    
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    /**
     * ========================================
     * KOLOM YANG BOLEH DIISI (MASS ASSIGNMENT)
     * ========================================
     */
    protected $fillable = [
        'kode_barang',
        'id_barang',
        'nama_barang',
        'id_jenis',
        'merk',
        'tahun_perolehan',
        'asal',
        'NIB',
        'serial_number',
        'ket',
        'status',
        'lokasi',
        'pemegang',
        'Catatan',
        'kode_jenis'
    ];

    /**
     * ========================================
     * RELASI DENGAN MODEL LAIN
     * ========================================
     */
    
    /**
     * Relasi ke JenisBarang - Satu barang punya satu jenis
     */
    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis', 'id_jenis');
    }

    /**
     * Alias untuk relasi jenisBarang
     */
    public function jenis()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis', 'id_jenis');
    }

    /**
     * ========================================
     * ACCESSOR (GETTER) UNTUK DISPLAY
     * ========================================
     */
    
    /**
     * Get NIB dengan berbagai fallback
     */
    public function getNibLengkapAttribute()
    {
        return $this->NIB 
            ?? $this->nib 
            ?? $this->kode_barang 
            ?? $this->serial_number 
            ?? '-';
    }

    /**
     * Get nama barang lengkap untuk display
     */
    public function getNamaLengkapAttribute()
    {
        $parts = [];
        
        // Merk (prioritas utama)
        if (!empty($this->merk) && trim($this->merk) !== '-') {
            $parts[] = $this->merk;
        }
        
        // Nama barang
        if (!empty($this->nama_barang) && trim($this->nama_barang) !== '-') {
            $parts[] = $this->nama_barang;
        }
        
        // Jika tidak ada keduanya, gunakan ID
        if (empty($parts)) {
            return 'Barang ID: ' . $this->id_barang;
        }
        
        return implode(' - ', $parts);
    }

    /**
     * Get display text untuk dropdown dengan format lengkap
     */
    public function getDisplayTextAttribute()
    {
        $displayParts = [];
        
        // 1. Nama/Merk barang (wajib)
        $namaBarang = $this->merk ?? $this->nama_barang ?? 'Barang ' . $this->id_barang;
        
        // 2. Pemegang (jika ada)
        if (!empty($this->pemegang) && trim($this->pemegang) !== '-') {
            $displayParts[] = '👤 ' . trim($this->pemegang);
        }
        
        // 3. Nama barang
        $displayParts[] = $namaBarang;
        
        // 4. Serial Number (jika ada)
        if (!empty($this->serial_number) && trim($this->serial_number) !== '-') {
            $displayParts[] = 'SN: ' . $this->serial_number;
        }
        
        // 5. NIB (jika ada)
        if (!empty($this->NIB) && $this->NIB != '-' && $this->NIB != '0') {
            $displayParts[] = 'NIB: ' . $this->NIB;
        }
        
        // 6. Lokasi (jika ada)
        if (!empty($this->lokasi) && trim($this->lokasi) !== '-') {
            $displayParts[] = '📍 ' . $this->lokasi;
        }
        
        return implode(' | ', $displayParts);
    }

    /**
     * ========================================
     * METHOD STATIC: GET BARANG BY JENIS
     * ========================================
     */
    
    /**
     * Ambil semua barang berdasarkan jenis barang
     * 
     * @param string $jenisId - ID jenis barang
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getByJenis($jenisId)
    {
        try {
            Log::info('🔍 [Barang] Fetching barang for jenis_id: ' . $jenisId);
            
            // Query dengan eager loading jenisBarang
            $barangList = self::with('jenisBarang')
                ->where('id_jenis', $jenisId)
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
                ->orderByRaw('COALESCE(pemegang, "") ASC')  // Pemegang kosong di akhir
                ->orderBy('merk', 'asc')
                ->orderBy('nama_barang', 'asc')
                ->get()
                ->map(function($item) {
                    // Format display text untuk setiap item
                    $displayParts = [];
                    
                    // Nama/Merk
                    $namaBarang = $item->merk ?? $item->nama_barang ?? 'Barang ' . $item->id_barang;
                    
                    // Pemegang
                    if (!empty($item->pemegang) && trim($item->pemegang) !== '-') {
                        $displayParts[] = '👤 ' . trim($item->pemegang);
                    }
                    
                    // Nama barang
                    $displayParts[] = $namaBarang;
                    
                    // Serial Number
                    if (!empty($item->serial_number) && trim($item->serial_number) !== '-') {
                        $displayParts[] = 'SN: ' . $item->serial_number;
                    }
                    
                    // NIB
                    if (!empty($item->NIB) && $item->NIB != '-' && $item->NIB != '0') {
                        $displayParts[] = 'NIB: ' . $item->NIB;
                    }
                    
                    // Lokasi
                    if (!empty($item->lokasi) && trim($item->lokasi) !== '-') {
                        $displayParts[] = '📍 ' . $item->lokasi;
                    }
                    
                    $item->display_text = implode(' | ', $displayParts);
                    
                    return $item;
                });

            Log::info('✅ [Barang] Found ' . $barangList->count() . ' barang for jenis_id: ' . $jenisId);
            
            // Debug: Log beberapa item pertama
            if ($barangList->count() > 0) {
                Log::info('📦 [Barang] Sample items:', [
                    'first_item' => $barangList->first()->only(['id_barang', 'merk', 'id_jenis']),
                    'total' => $barangList->count()
                ]);
            } else {
                Log::warning('⚠️ [Barang] No barang found for jenis_id: ' . $jenisId);
                
                // Cek apakah jenis_id valid
                $jenisExists = DB::table('jenis_barang')->where('id_jenis', $jenisId)->exists();
                Log::info('🔍 [Barang] Jenis exists: ' . ($jenisExists ? 'YES' : 'NO'));
                
                // Cek total barang di database
                $totalBarang = self::where('id_jenis', $jenisId)->count();
                Log::info('🔍 [Barang] Total barang in DB: ' . $totalBarang);
            }

            return $barangList;

        } catch (\Exception $e) {
            Log::error('❌ [Barang] Error in getByJenis: ' . $e->getMessage());
            Log::error('🔍 [Barang] Stack trace: ' . $e->getTraceAsString());
            return collect(); // Return empty collection
        }
    }

    /**
     * ========================================
     * SCOPE QUERIES
     * ========================================
     */
    
    /**
     * Scope: Barang berdasarkan jenis
     */
    public function scopeDenganJenis($query, $jenisId)
    {
        return $query->where('id_jenis', $jenisId);
    }

    /**
     * Scope: Barang tersedia (tidak rusak/dipinjam)
     */
    public function scopeTersedia($query)
    {
        return $query->whereIn('status', ['tersedia', 'aktif', 'baik', '']);
    }

    /**
     * Scope: Order by pemegang dan nama
     */
    public function scopeOrderedForDropdown($query)
    {
        return $query->orderByRaw('COALESCE(pemegang, "") ASC')
                    ->orderBy('merk', 'asc')
                    ->orderBy('nama_barang', 'asc');
    }

    /**
     * ========================================
     * LEGACY METHODS (BACKWARD COMPATIBILITY)
     * ========================================
     */
    
    /**
     * Get daftar semua ruangan
     */
    public static function getDaftarSemuaRuangan()
    {
        try {
            $ruanganList = self::select('lokasi')
                ->whereNotNull('lokasi')
                ->where('lokasi', '!=', '')
                ->where('lokasi', '!=', '-')
                ->distinct()
                ->pluck('lokasi')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            return $ruanganList;

        } catch (\Exception $e) {
            Log::error('❌ [Barang] Error getting ruangan: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get jenis barang by ruangan
     */
    public static function getJenisBarangByRuangan($ruangan)
    {
        try {
            $jenisList = self::with('jenisBarang')
                ->where('lokasi', $ruangan)
                ->select('id_jenis')
                ->distinct()
                ->get()
                ->map(function($item) {
                    return [
                        'id_jenis' => $item->id_jenis,
                        'nm_jenis' => $item->jenisBarang->nm_jenis ?? 'Jenis ' . $item->id_jenis
                    ];
                })
                ->filter()
                ->unique('id_jenis')
                ->sortBy('nm_jenis')
                ->values();

            return $jenisList;

        } catch (\Exception $e) {
            Log::error('❌ [Barang] Error getting jenis by ruangan: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * ========================================
     * VALIDATION RULES
     * ========================================
     */
    public static function getValidationRules($id = null)
    {
        $rules = [
            'id_barang' => 'required|unique:barang,id_barang',
            'nama_barang' => 'required|string|max:255',
            'id_jenis' => 'required|exists:jenis_barang,id_jenis',
            'merk' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:100',
            'pemegang' => 'nullable|string|max:100',
        ];

        if ($id) {
            $rules['id_barang'] = 'required|unique:barang,id_barang,' . $id . ',id_barang';
        }

        return $rules;
    }
}