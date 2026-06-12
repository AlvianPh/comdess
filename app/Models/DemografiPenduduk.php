<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemografiPenduduk extends Model
{
    protected $table = 'demografi_penduduk';

    protected $fillable = [
        'total_penduduk',
        'jumlah_laki_laki',
        'jumlah_perempuan',
        'jumlah_kk',
    ];

    public $timestamps = false;
}