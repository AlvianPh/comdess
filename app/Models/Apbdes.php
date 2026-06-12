<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apbdes extends Model
{
    protected $fillable = [
        'tahun', 'jenis', 'kode', 'uraian', 'anggaran',
        'realisasi', 'sumber_dana','kegiatan','subbidang','listbidang'
    ];
}
