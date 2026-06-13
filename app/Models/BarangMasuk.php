<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class BarangMasuk extends Model
{
    protected $fillable = [
        'produksi_id',
        'barang_id',
        'user_id',
        'tanggal_masuk',
        'jumlah_masuk',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'jumlah_masuk' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (BarangMasuk $barangMasuk) {
            $barangMasuk->barang->increment('stok', $barangMasuk->jumlah_masuk);
        });

        static::updated(function (BarangMasuk $barangMasuk) {
            $selisih = $barangMasuk->jumlah_masuk - $barangMasuk->getOriginal('jumlah_masuk');

            $barangMasuk->barang->increment('stok', $selisih);
        });

        static::deleted(function (BarangMasuk $barangMasuk) {
            $barangMasuk->barang->decrement('stok', $barangMasuk->jumlah_masuk);
        });
    }

    public function produksi(): BelongsTo
    {
        return $this->belongsTo(Produksi::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
