<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerahTerima extends Model
{
    protected $table = 'serah_terimas';

    protected $fillable = [
        'pemesanan_id',
        'vendor_id',
        'tanggal_serah_terima',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_serah_terima' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
