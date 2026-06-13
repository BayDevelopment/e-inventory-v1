<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = [
        'kategori_barang_id',
        'satuan_id',
        'kode_barang',
        'nama_barang',
        'stok',
        'keterangan',
    ];

    protected static function booted(): void
    {
        static::creating(function (Barang $barang) {
            if (empty($barang->kode_barang)) {
                $barang->kode_barang = self::generateKodeBarang();
            }
        });
    }

    public static function generateKodeBarang(): string
    {
        $lastBarang = self::query()
            ->where('kode_barang', 'like', 'BRG-%')
            ->orderByDesc('id')
            ->first();

        if (! $lastBarang) {
            return 'BRG-0001';
        }

        $lastNumber = (int) str_replace('BRG-', '', $lastBarang->kode_barang);

        $newNumber = $lastNumber + 1;

        return 'BRG-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function kategoriBarang(): BelongsTo
    {
        return $this->belongsTo(KategoriBarang::class);
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class);
    }

    public function produksis(): HasMany
    {
        return $this->hasMany(Produksi::class);
    }

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluars(): HasMany
    {
        return $this->hasMany(BarangKeluar::class);
    }
}
