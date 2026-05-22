<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arisan extends Model
{
    protected $fillable = [
        'nama_arisan',
        'deskripsi',
        'nominal_iuran',
        'tanggal_mulai',
        'status',
    ];

    /**
     * The pesertas that belong to the Arisan (many-to-many).
     */
    public function pesertas()
    {
        return $this->belongsToMany(Peserta::class, 'arisan_peserta')->withTimestamps();
    }

    /**
     * Get the pembayarans for the Arisan (has-many).
     */
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
