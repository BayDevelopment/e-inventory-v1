<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class BarangKeluar extends Model
{
     protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal_keluar',
        'jumlah_keluar',
        'tujuan',
        'keterangan',
    ];

    protected static function booted(): void
    {
        static::creating(function (BarangKeluar $barangKeluar) {
            if ($barangKeluar->barang->stok < $barangKeluar->jumlah_keluar) {
                throw ValidationException::withMessages([
                    'jumlah_keluar' => 'Stok barang tidak mencukupi.',
                ]);
            }
        });

        static::created(function (BarangKeluar $barangKeluar) {
            $barangKeluar->barang->decrement('stok', $barangKeluar->jumlah_keluar);
        });

        static::updating(function (BarangKeluar $barangKeluar) {
            $barang = $barangKeluar->barang;

            $stokDikembalikan = $barang->stok + $barangKeluar->getOriginal('jumlah_keluar');

            if ($stokDikembalikan < $barangKeluar->jumlah_keluar) {
                throw ValidationException::withMessages([
                    'jumlah_keluar' => 'Stok barang tidak mencukupi.',
                ]);
            }
        });

        static::updated(function (BarangKeluar $barangKeluar) {
            $selisih = $barangKeluar->jumlah_keluar - $barangKeluar->getOriginal('jumlah_keluar');

            $barangKeluar->barang->decrement('stok', $selisih);
        });

        static::deleted(function (BarangKeluar $barangKeluar) {
            $barangKeluar->barang->increment('stok', $barangKeluar->jumlah_keluar);
        });
    }

    protected $casts = [
        'tanggal_keluar' => 'date',
        'jumlah_keluar' => 'integer',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
