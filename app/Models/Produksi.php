<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produksi extends Model
{
      protected $fillable = [
        'barang_id',
        'user_id',
        'tanggal_produksi',
        'jumlah_produksi',
        'jumlah_reject',
        'shift',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_produksi' => 'date',
        'jumlah_produksi' => 'integer',
        'jumlah_reject' => 'integer',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barangMasuks(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }
}
