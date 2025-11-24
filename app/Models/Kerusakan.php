<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kerusakan extends Model
{
    use SoftDeletes;

    protected $table = 'kerusakan';
    protected $primaryKey = 'id_rusak';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_rusak',
        'nama',
        'id_barang',
        'nip',
        'bidang',
        'id_jenis',
        'kode_barang',
        'petugas_penerima',
        'tgl_kembali',
        'tanggal_lapor',
        'deskripsi_rusak',
        'petugas_kembali',
        'petugas_perbaikan',
        'level',
        'penanganan',
        'status',
        'unduh_cetak',
        'gambar',
        'tgl_lapor',
        'catatan_perbaikan'
    ];

    protected $casts = [
        'tgl_kembali' => 'datetime',
        'tanggal_lapor' => 'datetime',
        'tgl_lapor' => 'datetime',
        'unduh_cetak' => 'boolean',
        'deleted_at' => 'datetime'
    ];

    protected $dates = [
        'tgl_kembali',
        'tanggal_lapor',
        'tgl_lapor',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * RELASI
     * Hanya Barang → karena tabel pegawai TIDAK ADA
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * STATUS BADGE (sesuaikan dengan status di database)
     * Pending | Proses | Selesai
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'Pending' => '<span class="px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-xs">Pending</span>',
            'Proses' => '<span class="px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs">Proses</span>',
            'Selesai' => '<span class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">Selesai</span>',
        ];

        return $badges[$this->status] ?? '<span class="px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">-</span>';
    }

    public function getStatusTextAttribute()
    {
        return $this->status ?? '-';
    }

    /**
     * SCOPES (menyesuaikan status database)
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeProses($query)
    {
        return $query->where('status', 'Proses');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'Selesai');
    }

    public function scopeByPelapor($query, $nip)
    {
        return $query->where('nip', $nip);
    }

    public function scopeByPetugas($query, $nip)
    {
        return $query->where('petugas_perbaikan', $nip);
    }

    /**
     * Auto ID Generator — biarkan karena kamu memang pakai format RSK-…
     */
    public static function generateIdRusak()
    {
        $date = now()->format('ymd');
        $lastRecord = self::whereDate('created_at', today())
            ->orderBy('id_rusak', 'desc')
            ->first();

        if ($lastRecord) {
            $lastNumber = intval(substr($lastRecord->id_rusak, -3));
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return 'RSK-' . $date . '-' . $newNumber;
    }

    /**
     * Durasi perbaikan
     */
    public function getDurasiPerbaikanAttribute()
    {
        if ($this->tgl_lapor && $this->tgl_kembali) {
            $start = \Carbon\Carbon::parse($this->tgl_lapor);
            $end = \Carbon\Carbon::parse($this->tgl_kembali);

            $days = $end->diffInDays($start);
            $hours = $end->diffInHours($start) % 24;

            if ($days > 0) {
                return $days . ' hari ' . $hours . ' jam';
            } else {
                return $hours . ' jam';
            }
        }

        return '-';
    }
}
