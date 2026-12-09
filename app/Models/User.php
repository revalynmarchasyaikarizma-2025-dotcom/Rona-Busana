<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

        public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'user_id');
    }

    public function pakaians()
    {
        return $this->hasMany(Pakaian::class, 'vendor_id');
    }

    public function pengembalianVendor()
    {
        return $this->hasMany(Pengembalian::class, 'vendor_id');
    }

    public function pesananDiproses()
    {
        return $this->hasMany(Pemesanan::class, 'diproses_oleh');
    }
}
