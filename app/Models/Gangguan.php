<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gangguan extends Model
{
    use HasFactory;

    protected $table = 'gangguan';
    protected $primaryKey = 'id_gangguan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

protected $fillable = [
    'id_gangguan',
    'nip',
    'nama',
    'unit_kerja',
    'tanggal_lapor',
    'jenis_laporan',

    // Gangguan Jaringan
    'pilih_perangkat',
    'id_jenis_barang',
    'id_barang',
    'deskripsi_gangguan',
    'data_tambahan', // GUNAKAN KOLOM INI UNTUK LOKASI

    // Setting Jaringan
    'tanggal_permintaan',
    'lokasi_setting',
    'jumlah_perangkat',
    'tanggal_penggunaan',
    'deskripsi_setting',

    // Gangguan Perangkat
    'deskripsi_perangkat',

    // Common
    'status',
    'prioritas',
    'catatan_admin',
    'tanggal_selesai',
    'file_lampiran',
    'solusi',
];

    protected $casts = [
        'tanggal_lapor' => 'datetime',
        'tanggal_permintaan' => 'date',
        'tanggal_penggunaan' => 'date',
        'tanggal_selesai' => 'datetime',
        'jumlah_perangkat' => 'integer',
    ];

    protected $attributes = [
        'status' => 'diajukan',
        'prioritas' => 'Normal',
    ];

    /**
     * Boot method untuk auto-generate ID
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id_gangguan)) {
                $model->id_gangguan = self::generateId();
            }
        });
    }

    /**
     * Generate ID Gangguan otomatis
     */
    public static function generateId()
    {
        $prefix = 'GNG-' . date('Ymd') . '-';
        $lastRecord = self::where('id_gangguan', 'LIKE', $prefix . '%')
            ->orderBy('id_gangguan', 'DESC')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->id_gangguan, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi ke Barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis_barang', 'id_jenis');
    }

    /**
     * Relasi ke Pegawai - FIXED untuk tabel dash_pegawai
     */
    public function pegawai()
    {
        // Coba cari dengan nipbaru dulu, kalau tidak ada coba niplama
        return $this->belongsTo(Pegawai::class, 'nip', 'nipbaru')
            ->withDefault(function ($pegawai, $parent) {
                // Fallback ke niplama jika nipbaru tidak ada
                $found = Pegawai::where('niplama', $parent->nip)->first();
                return $found ?? $pegawai;
            });
    }

    /**
     * Accessor untuk mendapatkan nama
     * Priority: 1. Kolom nama di gangguan, 2. Relasi pegawai, 3. Cari manual
     */
    public function getNamaLengkapAttribute()
    {
        // 1. Cek kolom nama langsung
        if (!empty($this->attributes['nama'])) {
            return $this->attributes['nama'];
        }

        // 2. Cek relasi pegawai yang sudah di-load
        if ($this->relationLoaded('pegawai') && $this->pegawai) {
            return $this->pegawai->nama;
        }

        // 3. Cari manual by NIP
        if (!empty($this->nip)) {
            $pegawai = Pegawai::where('nipbaru', $this->nip)
                ->orWhere('niplama', $this->nip)
                ->first();

            if ($pegawai) {
                return $pegawai->nama;
            }
        }

        return 'N/A';
    }

    /**
     * Accessor untuk mendapatkan unit kerja
     * Priority: 1. Kolom unit_kerja di gangguan, 2. Relasi pegawai, 3. Cari manual
     */
    public function getUnitKerjaLengkapAttribute()
    {
        // 1. Cek kolom unit_kerja langsung
        if (!empty($this->attributes['unit_kerja'])) {
            return $this->attributes['unit_kerja'];
        }

        // 2. Cek relasi pegawai yang sudah di-load
        if ($this->relationLoaded('pegawai') && $this->pegawai) {
            return $this->pegawai->unitkerja ?? $this->pegawai->unit_kerja ?? 'N/A';
        }

        // 3. Cari manual by NIP
        if (!empty($this->nip)) {
            $pegawai = Pegawai::where('nipbaru', $this->nip)
                ->orWhere('niplama', $this->nip)
                ->first();

            if ($pegawai) {
                return $pegawai->unitkerja ?? $pegawai->unit_kerja ?? 'N/A';
            }
        }

        return 'N/A';
    }

    /**
     * Accessor untuk deskripsi lengkap
     */
    public function getDeskripsiLengkapAttribute()
    {
        if ($this->jenis_laporan === 'gangguan_jaringan') {
            return $this->deskripsi_gangguan;
        } elseif ($this->jenis_laporan === 'setting_jaringan') {
            return $this->deskripsi_setting;
        } elseif ($this->jenis_laporan === 'gangguan_perangkat') {
            return $this->deskripsi_perangkat;
        }

        return '-';
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter berdasarkan jenis laporan
     */
    public function scopeJenisLaporan($query, $jenis)
    {
        return $query->where('jenis_laporan', $jenis);
    }

    /**
     * Scope untuk filter berdasarkan periode
     */
    public function scopePeriode($query, $bulan = null, $tahun = null)
    {
        if ($bulan) {
            $query->whereMonth('tanggal_lapor', $bulan);
        }
        if ($tahun) {
            $query->whereYear('tanggal_lapor', $tahun);
        }
        return $query;
    }

    /**
     * Scope untuk gangguan yang belum selesai
     */
    public function scopeBelumSelesai($query)
    {
        return $query->whereIn('status', ['diajukan', 'proses_perbaikan']);
    }

    /**
     * Scope untuk gangguan yang sudah selesai
     */
    public function scopeSudahSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'diajukan' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            'proses_perbaikan' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
            'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'diajukan' => 'Diajukan',
            'proses_perbaikan' => 'Proses Perbaikan',
            'selesai' => 'Selesai',
            default => ucfirst($this->status)
        };
    }

    /**
     * Get jenis laporan badge class
     */
    public function getJenisLaporanBadgeClassAttribute()
    {
        return match ($this->jenis_laporan) {
            'gangguan_jaringan' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
            'setting_jaringan' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            'gangguan_perangkat' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Get jenis laporan label
     */
    public function getJenisLaporanLabelAttribute()
    {
        return match ($this->jenis_laporan) {
            'gangguan_jaringan' => 'Gangguan Jaringan',
            'setting_jaringan' => 'Setting Jaringan',
            'gangguan_perangkat' => 'Gangguan Perangkat',
            default => ucfirst(str_replace('_', ' ', $this->jenis_laporan))
        };
    }

    /**
     * Get prioritas badge class
     */
    public function getPrioritasBadgeClassAttribute()
    {
        return match ($this->prioritas) {
            'Normal' => 'bg-gray-100 text-gray-800',
            'Tinggi' => 'bg-orange-100 text-orange-800',
            'Urgent' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Helper method untuk mendapatkan data pegawai by NIP
     * Ini lebih efisien daripada relasi karena struktur tabel pegawai
     */
    public function getPegawaiData()
    {
        if (empty($this->nip)) {
            return null;
        }

        static $cache = [];

        // Cek cache dulu
        if (isset($cache[$this->nip])) {
            return $cache[$this->nip];
        }

        // Query pegawai
        $pegawai = Pegawai::where('nipbaru', $this->nip)
            ->orWhere('niplama', $this->nip)
            ->first();

        // Simpan di cache
        $cache[$this->nip] = $pegawai;

        return $pegawai;
    }

    /**
     * Scope untuk preload nama dan unit kerja
     * Gunakan ini saat query untuk performa lebih baik
     */
    public function scopeWithPegawaiData($query)
    {
        return $query->select('gangguan.*')
            ->leftJoin('dash_pegawai', function ($join) {
                $join->on('gangguan.nip', '=', 'dash_pegawai.nipbaru')
                    ->orOn('gangguan.nip', '=', 'dash_pegawai.niplama');
            })
            ->addSelect([
                'dash_pegawai.nama as pegawai_nama',
                'dash_pegawai.unitkerja as pegawai_unitkerja'
            ]);
    }
}