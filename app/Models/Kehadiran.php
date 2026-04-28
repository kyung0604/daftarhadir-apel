<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    protected $table = 'kehadiran';

    protected $fillable = [
        'tanggal',
        'jenis_identitas',
        'nomor_identitas',
        'nama',
        'jenis_kelamin',
        'jabatan',
        'unit_kerja',
        'status_kehadiran',
        'foto_apel',
        'surat_keterangan',
        'laporan_dinas_luar',
        'latitude',
        'longitude',
    ];
}