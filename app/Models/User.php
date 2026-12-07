<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke seluruh transaksi milik user
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    // Relasi ke permintaan barang customer
    public function permintaanBarangs(): HasMany
    {
        return $this->hasMany(PermintaanBarang::class);
    }

    // Relasi ke notifikasi user
    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }
}
