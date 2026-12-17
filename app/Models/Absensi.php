<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $fillable = [
        'kegiatan_id',
        'pegawai_id',
        'waktu_absen',
        'jarak_meter',
        'lat',
        'lng',
        'dalam_radius',
        'metode_foto',
        'foto_path',
        'ttd_path',
    ];

    protected $casts = [
        'waktu_absen' => 'datetime',
        'dalam_radius' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}