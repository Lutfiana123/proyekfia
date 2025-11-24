<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Dashpegawai extends Authenticatable
{
    use Notifiable;

    protected $table = 'dash_pegawai';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'golongan',
        'unit_kerja',
        'email',
        'telepon',
        'alamat',
        'status_pegawai',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel m_unitkerja
     * Pegawai BELONGS TO UnitKerja
     */
    public function unitKerja()
    {
        return $this->belongsTo(Munitkerja::class, 'id_unitkerja', 'id');
    }
}
