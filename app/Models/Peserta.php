<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $fillable = [
        'nama',
        'no_telepon',
        'alamat',
    ];

    /**
     * The arisans that belong to the Peserta (many-to-many).
     */
    public function arisans()
    {
        return $this->belongsToMany(Arisan::class, 'arisan_peserta')->withTimestamps();
    }

    /**
     * Get the pembayarans for the Peserta (has-many).
     */
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
