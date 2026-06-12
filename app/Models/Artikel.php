<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Artikel extends Model
{
    protected $table = 'articles';
    protected $fillable = [
        'judul', 'slug', 'isi', 'gambar',
        'seo_title', 'seo_description', 'seo_keywords', 'tanggal', 'kategori'
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->slug = Str::slug($model->judul);
        });
    }
    public function getTanggalFormattedAttribute()
{
    return Carbon::parse($this->tanggal)->format('d M Y');
}
}
