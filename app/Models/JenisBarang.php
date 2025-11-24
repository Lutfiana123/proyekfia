<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBarang extends Model
{
    use HasFactory;

    protected $table = 'jenis_barang';
    protected $primaryKey = 'id_jenis';
    
    // Set sesuai dengan tipe data id_jenis di database
    public $incrementing = false;
    protected $keyType = 'string';
    
    public $timestamps = false;

    protected $fillable = [
        'id_jenis',
        'nm_jenis',
        'keterangan'
    ];

    /**
     * ========================================
     * RELASI DENGAN MODEL LAIN
     * ========================================
     */
    
    /**
     * Relasi ke Barang - Satu jenis memiliki banyak barang
     */
    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_jenis', 'id_jenis');
    }

    /**
     * Relasi ke Kerusakan
     */
    public function kerusakan()
    {
        return $this->hasMany(Kerusakan::class, 'id_jenis_barang', 'id_jenis');
    }

    /**
     * Relasi ke Gangguan
     */
    public function gangguan()
    {
        return $this->hasMany(Gangguan::class, 'id_jenis_barang', 'id_jenis');
    }

    /**
     * ========================================
     * SCOPE QUERIES
     * ========================================
     */
    
    /**
     * Scope untuk jenis barang yang aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk ordering berdasarkan nama
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('nm_jenis', 'asc');
    }

    /**
     * ========================================
     * STATIC METHODS
     * ========================================
     */
    
    /**
     * Get jenis barang untuk dropdown
     */
    public static function getForDropdown()
    {
        return self::select('id_jenis', 'nm_jenis')
            ->orderBy('nm_jenis')
            ->get()
            ->pluck('nm_jenis', 'id_jenis');
    }

    /**
     * Get jenis barang yang memiliki barang
     */
    public static function getWithBarang()
    {
        return self::has('barang')
            ->with('barang')
            ->orderBy('nm_jenis')
            ->get();
    }

    /**
     * ========================================
     * ACCESSOR & MUTATOR
     * ========================================
     */
    
    /**
     * Get formatted name for display
     */
    public function getDisplayNameAttribute()
    {
        return $this->nm_jenis ?? 'Jenis ' . $this->id_jenis;
    }

    /**
     * Get total barang count
     */
    public function getTotalBarangAttribute()
    {
        return $this->barang()->count();
    }
}