<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\User;

class Pegawai extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'dash_pegawai';

    protected $fillable = [
        'niplama',
        'nipbaru',
        'nama',
        'email',
        'username', // ✅ Tambahkan username
        'id_unitkerja',
        'unitkerja',
        'id_eselon',
        'eselon',
        'id_wilayah',
        'wilayah',
        'status',
        'id_golongan',
        'id_fungsional',
        'avatar',
        'salt',
        'hash',
        'last_login',
        'is_aktif',
        'gmail',
        'fcm_token',
        'no_wa',
        'foto',
    ];

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false; // Jika tidak ada created_at/updated_at

    protected $hidden = [
        'salt',
        'hash',
        'fcm_token',
    ];

    protected $casts = [
        'last_login' => 'integer',
        'is_aktif' => 'boolean',
    ];

    /**
     * Get username from email
     */
    public function getUsernameFromEmail()
    {
        if (!$this->email) {
            return null;
        }
        return strstr($this->email, '@', true);
    }

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->hasOne(User::class, 'nip', 'nipbaru')
                    ->orWhere('nip', $this->niplama);
    }

    /**
     * Relationship dengan Kerusakan
     */
    public function kerusakan()
    {
        return $this->hasMany(Kerusakan::class, 'nip', 'nipbaru');
    }

    /**
     * Relationship dengan Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'nip', 'nipbaru');
    }

    /**
     * Relationship dengan Gangguan
     */
    public function gangguan()
    {
        return $this->hasMany(Gangguan::class, 'nip', 'nipbaru');
    }

    /**
     * Scope untuk pegawai aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_aktif', true)
                    ->where('status', 'PNS');
    }

    /**
     * Scope berdasarkan unit kerja
     */
    public function scopeByUnitKerja($query, $unitKerja)
    {
        return $query->where('unitkerja', $unitKerja);
    }

    /**
     * Scope berdasarkan username
     */
    public function scopeByUsername($query, $username)
    {
        return $query->where('username', $username)
                    ->orWhere('email', 'LIKE', $username . '@%');
    }

    /**
     * Get nama lengkap dengan NIP
     */
    public function getNamaLengkapAttribute()
    {
        $nip = $this->nipbaru ?? $this->niplama;
        return "{$this->nama} ({$nip})";
    }

    /**
     * Get display username
     */
    public function getDisplayUsernameAttribute()
    {
        return $this->username ?? $this->getUsernameFromEmail();
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'PNS' => 'success',
            'PPPK' => 'info',
            'Non-PNS' => 'warning',
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Verifikasi password
     */
    public function verifyPassword($password)
    {
        if (empty($this->salt) || empty($this->hash)) {
            return false;
        }

        $inputHash = hash('sha512', $this->salt . $password);
        return hash_equals($this->hash, $inputHash);
    }

    /**
     * Update last login
     */
    public function updateLastLogin()
    {
        $this->update(['last_login' => now()->timestamp]);
    }
    
}
