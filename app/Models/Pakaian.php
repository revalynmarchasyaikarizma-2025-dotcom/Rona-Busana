<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pakaian extends Model
{
    protected $table = 'pakaians';

    protected $fillable = [
        'kategori_pakaian_id',
        'nama_pakaian',
        'deskripsi',
        'ukuran',
        'harga_sewa',
        'stok',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            KategoriPakaian::class,
            'kategori_pakaian_id'
        );
    }
}
