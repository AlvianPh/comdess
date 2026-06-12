<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RpjmProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'rpjm_id',
        'bidang',
        'program',
        'kegiatan',
        'listbidang',
        'periode',
        'lokasi',
        'sasaran',
        'volume',
        'satuan',
        'waktu',
        'pagu',
        'sumber_dana',
        'pelaksana',
    ];

    public function rpjm()
    {
        return $this->belongsTo(RpjmDesa::class, 'rpjm_id');
    }
}
