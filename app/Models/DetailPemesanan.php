<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPemesanan extends Model
{
    protected $table = 'detail_pemesanans';

    protected $fillable = [
        'pemesanan_id',
        'pakaian_id',
        'jumlah',
        'harga_sewa',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function pakaian(): BelongsTo
    {
        return $this->belongsTo(Pakaian::class);
    }
}
