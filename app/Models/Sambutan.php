<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sambutan extends Model
{
    use HasFactory;
protected $table = 'sambutans';
    protected $fillable = [
        'nama',
        'jabatan',
        'periode',
        'gambar',
        'isi'
    ];
}
