<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeri';
    protected $fillable = ['judul'];

public function foto()
{
    return $this->hasMany(GaleriFoto::class);
}

}
