<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Storage;

class AdminLaporanController extends Controller
{
    public function show(Kegiatan $kegiatan)
    {
        $pegawais = Pegawai::orderBy('nama')->get();
        $absensis = Absensi::where('kegiatan_id', $kegiatan->id)
            ->get()
            ->keyBy('pegawai_id');

        $rows = $pegawais->map(function (Pegawai $p) use ($absensis) {
            $rec = $absensis->get($p->id);

            return [
                'pegawai_id' => $p->id,
                'nip' => $p->nip,
                'nama' => $p->nama,
                'jabatan' => $p->jabatan,
                'satuan_kerja' => $p->satuan_kerja,
                'sudah_absen' => (bool) $rec,
                'absensi' => $rec ? [
                    'id' => $rec->id,
                    'waktu' => $rec->waktu_absen->format('d/m/Y H:i:s') . ' WIB',
                    'jarak_meter' => $rec->jarak_meter,
                    'dalam_radius' => $rec->dalam_radius,
                    'metode_foto' => $rec->metode_foto,
                    'foto_url' => $rec->foto_path ? Storage::url($rec->foto_path) : null,
                    'ttd_url' => Storage::url($rec->ttd_path),
                ] : null,
            ];
        });

        $total = $pegawais->count();
        $hadir = $absensis->count();

        return response()->json([
            'kegiatan' => $kegiatan,
            'kpi' => [
                'total' => $total,
                'hadir' => $hadir,
                'belum' => max(0, $total - $hadir),
                'persen' => $total > 0 ? (int) round(($hadir / $total) * 100) : 0,
            ],
            'rows' => $rows,
        ]);
    }
}