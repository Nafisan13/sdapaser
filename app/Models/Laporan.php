<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_laporan',
        'nama_lengkap',
        'desa_kelurahan',
        'bidang',
        'no_hp',
        'isi_laporan',
        'lampiran_foto',
        'lampiran_dokumen',
    ];
}
