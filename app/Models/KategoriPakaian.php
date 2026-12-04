<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriPakaian extends Model
{
    protected $table = 'kategori_pakaians';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];
}
