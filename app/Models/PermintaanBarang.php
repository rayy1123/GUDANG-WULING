<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermintaanBarang extends Model
{
    protected $fillable = [
        'user_id',
        'barang_id',
        'jumlah',
        'keterangan',
        'status',
        'catatan_admin',
    ];

    // Relasi ke customer yang mengajukan permintaan
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke barang yang diminta
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    // Relasi ke notifikasi permintaan
    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'permintaan_barang_id');
    }
}
