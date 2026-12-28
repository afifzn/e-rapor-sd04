<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'pemda',
    'dinas',
    'nama_sekolah',
    'npsn',
    'alamat',
    'kodepos',
    'kepsek',
    'nip_kepsek',
    'tempat_rapor',
    'tanggal_rapor',
    'logo_pemda',
    'logo_sekolah',
])]
class SchoolSetting extends Model
{
    //
}
