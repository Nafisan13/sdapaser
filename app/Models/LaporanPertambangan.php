<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanPertambangan extends Model
{
    use HasFactory;

    protected $table = 'laporan_pertambangan';

    protected $fillable = [
        'no_laporan',
        'nama',
        'desa',
        'nomor_hp',
        'isi_laporan',
        'lampiran_foto',
        'lampiran_dokumen',
    ];
}
