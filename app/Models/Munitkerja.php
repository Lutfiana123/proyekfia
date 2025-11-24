<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Munitkerja extends Model
{
    protected $table = 'm_unitkerja';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'unitkerja',
    ];

    public function pegawai()
    {
        return $this->hasMany(Mpegawai::class, 'id_unitkerja', 'id');
    }
}
