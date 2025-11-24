<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_pinjam';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'id_pinjam',
        'nip',
        'nama',
        'bidang',
        'unit_kerja',
        'id_barang',
        'tgl_pinjam',
        'tgl_rencana_kembali',
        'tgl_kembali_aktual',
        'keperluan',
        'status',
        'file_path',
        'catatan'
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_rencana_kembali' => 'date',
        'tgl_kembali_aktual' => 'date',
    ];

    // ================= RELATIONSHIPS =================

    /**
     * Relasi ke Barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Relasi ke Pegawai (dash_pegawai) via nipbaru
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nipbaru');
    }

    /**
     * Relasi ke Pegawai (dash_pegawai) via niplama - sebagai fallback
     */
    public function pegawaiLama()
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'niplama');
    }

    // ================= ACCESSORS =================

    /**
     * Accessor: Nama Lengkap
     * Prioritas: peminjaman.nama -> pegawai.nama -> query manual -> '-'
     */
    public function getNamaLengkapAttribute()
    {
        // 1. Dari field nama di peminjaman
        if (!empty($this->nama)) {
            return $this->nama;
        }

        // 2. Dari relasi pegawai (nipbaru)
        if ($this->pegawai && !empty($this->pegawai->nama)) {
            return $this->pegawai->nama;
        }

        // 3. Dari relasi pegawaiLama (niplama)
        if ($this->pegawaiLama && !empty($this->pegawaiLama->nama)) {
            return $this->pegawaiLama->nama;
        }

        // 4. Query manual ke dash_pegawai
        if (!empty($this->nip)) {
            $pegawaiData = DB::table('dash_pegawai')
                ->where('nipbaru', $this->nip)
                ->orWhere('niplama', $this->nip)
                ->first();

            if ($pegawaiData && !empty($pegawaiData->nama)) {
                return $pegawaiData->nama;
            }
        }

        return '-';
    }

    public function getNamaPeminjamAttribute()
    {
        return $this->nama_lengkap;
    }

    public function getUnitKerjaPeminjamAttribute()
    {
        return $this->unit_kerja_lengkap;
    }
    /**
     * Accessor: NIP Lengkap
     */
    public function getNipLengkapAttribute()
    {
        return $this->nip ?? '-';
    }

    /**
     * Accessor: Unit Kerja Lengkap
     * Prioritas: unit_kerja -> bidang -> pegawai.unitkerja -> pegawai.bidang -> query manual -> '-'
     */
    public function getUnitKerjaLengkapAttribute()
    {
        // 1. Dari field unit_kerja
        if (!empty($this->unit_kerja)) {
            return $this->unit_kerja;
        }

        // 2. Dari field bidang
        if (!empty($this->bidang)) {
            return $this->bidang;
        }

        // 3. Dari relasi pegawai
        if ($this->pegawai) {
            if (!empty($this->pegawai->unitkerja)) {
                return $this->pegawai->unitkerja;
            }
            if (!empty($this->pegawai->bidang)) {
                return $this->pegawai->bidang;
            }
        }

        // 4. Dari relasi pegawaiLama
        if ($this->pegawaiLama) {
            if (!empty($this->pegawaiLama->unitkerja)) {
                return $this->pegawaiLama->unitkerja;
            }
            if (!empty($this->pegawaiLama->bidang)) {
                return $this->pegawaiLama->bidang;
            }
        }

        // 5. Query manual
        if (!empty($this->nip)) {
            $pegawaiData = DB::table('dash_pegawai')
                ->where('nipbaru', $this->nip)
                ->orWhere('niplama', $this->nip)
                ->first();

            if ($pegawaiData) {
                if (!empty($pegawaiData->unitkerja)) {
                    return $pegawaiData->unitkerja;
                }
                if (!empty($pegawaiData->bidang)) {
                    return $pegawaiData->bidang;
                }
                if (!empty($pegawaiData->id_unitkerja)) {
                    return $pegawaiData->id_unitkerja;
                }
            }
        }

        return '-';
    }

    /**
     * Accessor: Nama Barang Lengkap
     */
    public function getNamaBarangLengkapAttribute()
    {
        if (!$this->barang) {
            return '-';
        }

        $barang = $this->barang;

        if (!empty($barang->merk)) {
            return $barang->merk;
        }

        if (!empty($barang->nama_barang)) {
            return $barang->nama_barang;
        }

        if (!empty($barang->nama)) {
            return $barang->nama;
        }

        return 'Barang ID: ' . $this->id_barang;
    }

    /**
     * Accessor: NIB Barang
     */
    public function getNibBarangAttribute()
    {
        if (!$this->barang) {
            return '-';
        }

        $barang = $this->barang;

        // Coba berbagai field NIB
        $nib = $barang->nib
            ?? $barang->NIB
            ?? $barang->kode_barang
            ?? $barang->no_inventaris
            ?? $barang->kode_inventaris
            ?? null;

        // Jika masih kosong, query langsung
        if (empty($nib) && !empty($this->id_barang)) {
            $barangData = DB::table('barang')
                ->where('id_barang', $this->id_barang)
                ->first();

            if ($barangData) {
                $nib = $barangData->nib
                    ?? $barangData->NIB
                    ?? $barangData->kode_barang
                    ?? $barangData->no_inventaris
                    ?? null;
            }
        }

        return $nib ?? '-';
    }

    /**
     * Accessor: Lokasi Barang
     */
    public function getLokasiBarangAttribute()
    {
        if (!$this->barang) {
            // Fallback ke unit_kerja peminjam
            return $this->unit_kerja_lengkap;
        }

        $barang = $this->barang;

        $lokasi = $barang->lokasi
            ?? $barang->ruangan
            ?? $barang->pemegang
            ?? null;

        // Jika masih kosong, gunakan unit kerja peminjam
        if (empty($lokasi)) {
            return $this->unit_kerja_lengkap;
        }

        return $lokasi;
    }

    /**
     * Accessor: Jenis Barang
     */
    public function getJenisBarangAttribute()
    {
        if (!$this->barang || !$this->barang->jenisBarang) {
            return '-';
        }

        return $this->barang->jenisBarang->nm_jenis ?? '-';
    }

    /**
     * Accessor: Status Badge Class (untuk UI)
     */
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'Dipinjam' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            'Dikembalikan' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
        };
    }

    /**
     * Accessor: Status Icon (untuk UI)
     */
    public function getStatusIconAttribute()
    {
        return match ($this->status) {
            'Dipinjam' => 'box-open',
            'Dikembalikan' => 'check-circle',
            default => 'question-circle'
        };
    }

    /**
     * Accessor: Is Overdue (Terlambat)
     */
    public function getIsOverdueAttribute()
    {
        if ($this->status !== 'Dipinjam' || !$this->tgl_rencana_kembali) {
            return false;
        }

        $today = now();
        $returnDate = \Carbon\Carbon::parse($this->tgl_rencana_kembali);

        return $today->gt($returnDate);
    }

    /**
     * Accessor: Durasi Peminjaman (dalam hari)
     */
    public function getDurasiPeminjamanAttribute()
    {
        if (!$this->tgl_pinjam) {
            return 0;
        }

        $start = \Carbon\Carbon::parse($this->tgl_pinjam);
        $end = $this->tgl_kembali_aktual
            ? \Carbon\Carbon::parse($this->tgl_kembali_aktual)
            : now();

        return $start->diffInDays($end);
    }

    // ================= SCOPES =================

    /**
     * Scope: Dipinjam
     */
    public function scopeDipinjam($query)
    {
        return $query->where('status', 'Dipinjam');
    }

    /**
     * Scope: Dikembalikan
     */
    public function scopeDikembalikan($query)
    {
        return $query->where('status', 'Dikembalikan');
    }

    /**
     * Scope: Terlambat
     */
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'Dipinjam')
            ->whereDate('tgl_rencana_kembali', '<', now());
    }

    /**
     * Scope: Periode
     */
    public function scopePeriode($query, $bulan = null, $tahun = null)
    {
        if ($tahun) {
            $query->whereYear('tgl_pinjam', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tgl_pinjam', $bulan);
        }

        return $query;
    }

    /**
     * Scope: By NIP
     */
    public function scopeByNip($query, $nip)
    {
        return $query->where('nip', $nip);
    }

    /**
     * Scope: By Unit Kerja
     */
    public function scopeByUnitKerja($query, $unitKerja)
    {
        return $query->where(function ($q) use ($unitKerja) {
            $q->where('unit_kerja', $unitKerja)
                ->orWhere('bidang', $unitKerja);
        });
    }
}