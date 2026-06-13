<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
