<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPakaian extends Model
{
    protected $table = 'kategori_pakaians';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function pakaians(): HasMany
    {
        return $this->hasMany(Pakaian::class, 'kategori_pakaian_id');
    }
}
