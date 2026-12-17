<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $fillable = [
        'kode_kegiatan',
        'nama',
        'keterangan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'lokasi',
        'lat',
        'lng',
        'radius',
        'status',
        'aktif_foto',
        'validasi_gps',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'lat' => 'float',
        'lng' => 'float',
        'radius' => 'integer',
        'aktif_foto' => 'boolean',
        'validasi_gps' => 'boolean',
    ];

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Evaluasi status link kegiatan: ACTIVE | UPCOMING | ENDED
     */
    public function evaluateLinkState(): string
    {
        if ($this->status === 'Selesai') {
            return 'ENDED';
        }
        if ($this->status === 'Terjadwal') {
            return 'UPCOMING';
        }

        $now = Carbon::now('Asia/Jakarta');
        $date = $this->tanggal->format('Y-m-d');
        $start = Carbon::parse("{$date} {$this->jam_mulai}", 'Asia/Jakarta');
        $end = Carbon::parse("{$date} {$this->jam_selesai}", 'Asia/Jakarta');

        if ($now->lt($start)) {
            return 'UPCOMING';
        }
        if ($now->gt($end)) {
            return 'ENDED';
        }

        return 'ACTIVE';
    }
}