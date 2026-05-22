<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'arisan_id',
        'peserta_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'status_pembayaran',
    ];

    /**
     * Get the arisan that owns the Pembayaran (belongs-to).
     */
    public function arisan()
    {
        return $this->belongsTo(Arisan::class);
    }

    /**
     * Get the peserta that owns the Pembayaran (belongs-to).
     */
    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }
}
