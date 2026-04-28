<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nama',
        'nip',
        'jenis_kelamin',
        'jabatan',
        'unit_kerja',
        'status'
    ];
    public function unit()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja');
    }
}
