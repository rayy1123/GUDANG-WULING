<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'stok',
        'satuan',
        'lokasi',
        'deskripsi',
    ];

    // Relasi ke transaksi barang masuk dan keluar
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    // Relasi ke permintaan barang dari customer
    public function permintaanBarangs(): HasMany
    {
        return $this->hasMany(PermintaanBarang::class);
    }
}
