<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Pegawai;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users'; // pastikan nama tabel sesuai
    protected $primaryKey = 'id'; // default

    protected $fillable = [
        'username',
        'password',
        'level',
        'nama_pegawai',
        'nipbaru',
        'id_unitkerja',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        // tambahkan casting kalau perlu, misalnya:
        // 'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke UnitKerja
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unitkerja', 'id_unitkerja');
    }

    /**
     * Relasi ke Kerusakan (laporan yang dibuat user)
     */
    public function laporanKerusakan()
    {
        return $this->hasMany(Kerusakan::class, 'nip', 'nipbaru');
    }

    /**
     * Cek apakah user admin
     */
    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    /**
     * Cek apakah user biasa
     */
    public function isUser()
    {
        return $this->level === 'user';
    }

    /**
     * Akses helper bidang (nama unit kerja)
     */
    public function getBidangNameAttribute()
    {
        return optional($this->unitKerja)->unitkerja
            ?? $this->bidang   // kalau ada kolom "bidang" langsung di tabel users
            ?? '-';
    }

    public function pegawai()
{
    // Relasi 1:1 antar id
    return $this->hasOne(Pegawai::class, 'id', 'id');
}

}