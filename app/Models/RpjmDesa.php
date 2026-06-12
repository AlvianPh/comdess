<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RpjmDesa extends Model
{
    use HasFactory;

protected $fillable = [
    'tahun_mulai',
    'tahun_selesai',
    'visi',
    'misi',
    'title',
    'file',
];

    public function programs()
    {
        return $this->hasMany(RpjmProgram::class, 'rpjm_id');
    }
}
