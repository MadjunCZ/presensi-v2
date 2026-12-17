<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'satuan_kerja',
    ];

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }
}