<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'm_unitkerja';
    protected $primaryKey = 'id'; // kolom primary key di tabel m_unitkerja
    public $timestamps = false;

    protected $fillable = [
        'unitkerja'
    ];
}
