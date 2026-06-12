<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RkpDesa extends Model
{
    protected $fillable = [
        'tahun', 'listbidang', 'program', 'kegiatan', 'lokasi','sasaran',
        'volume', 'anggaran', 'sumber_dana', 'waktu', 'pelaksana','file'
    ];
}
