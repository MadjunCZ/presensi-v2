<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AbsensiPublicController extends Controller
{
    public function showForm(string $kode)
    {
        $kegiatan = Kegiatan::where('kode_kegiatan', $kode)->first();
        $linkState = $kegiatan ? $kegiatan->evaluateLinkState() : 'NOT_FOUND';

        return view('form_absensi', [
            'kegiatan' => $kegiatan,
            'linkState' => $linkState,
        ]);
    }

    public function lookupPegawai(string $nip)
    {
        $cleanNip = preg_replace('/\D/', '', $nip) ?? '';
        $pegawai = Pegawai::where('nip', $cleanNip)->first();

        if (!$pegawai) {
            return response()->json([
                'found' => false,
                'message' => 'NIP tidak terdaftar pada data pegawai.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'data' => [
                'nip' => $pegawai->nip,
                'nama' => $pegawai->nama,
                'jabatan' => $pegawai->jabatan,
                'satker' => $pegawai->satuan_kerja,
            ],
        ]);
    }

    public function store(Request $request, string $kode)
    {
        $kegiatan = Kegiatan::where('kode_kegiatan', $kode)->first();
        if (!$kegiatan) {
            return response()->json(['message' => 'Kegiatan tidak ditemukan.'], 404);
        }

        $state = $kegiatan->evaluateLinkState();
        if ($state !== 'ACTIVE') {
            return response()->json([
                'message' => $state === 'UPCOMING'
                    ? 'Kegiatan belum dimulai. Absensi belum dibuka.'
                    : 'Waktu absensi untuk kegiatan ini telah berakhir.',
            ], 403);
        }

        $validated = $request->validate([
            'nip' => ['required', 'digits:18'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'metode_foto' => ['required', 'in:Selfie GPS,Upload Foto,Tanpa Foto'],
            'foto_base64' => [$kegiatan->aktif_foto ? 'required' : 'nullable', 'string'],
            'ttd_base64' => ['required', 'string'],
        ]);

        $pegawai = Pegawai::where('nip', $validated['nip'])->first();
        if (!$pegawai) {
            return response()->json(['message' => 'NIP tidak terdaftar pada data pegawai.'], 422);
        }

        // Cek apakah pegawai sudah absen di kegiatan ini
        $alreadyExists = Absensi::where('kegiatan_id', $kegiatan->id)
            ->where('pegawai_id', $pegawai->id)
            ->exists();

        if ($alreadyExists) {
            return response()->json(['message' => 'Anda sudah mengisi absensi untuk kegiatan ini.'], 409);
        }

        // Validasi jarak GPS server-side (rumus Haversine)
        $jarak = 0;
        $dalamRadius = true;

        if ($kegiatan->validasi_gps) {
            if (!isset($validated['lat'], $validated['lng'])) {
                return response()->json(['message' => 'Koordinat GPS wajib dikirim.'], 422);
            }

            $jarak = $this->haversineMeters(
                (float) $kegiatan->lat,
                (float) $kegiatan->lng,
                (float) $validated['lat'],
                (float) $validated['lng']
            );
            $dalamRadius = $jarak <= $kegiatan->radius;

            if (!$dalamRadius) {
                return response()->json([
                    'message' => "Posisi Anda berada di luar radius absensi ({$jarak}m dari maksimal {$kegiatan->radius}m).",
                ], 422);
            }
        }

        // Simpan file foto & tanda tangan ke storage/app/public
        $fotoPath = null;
        if ($kegiatan->aktif_foto && !empty($validated['foto_base64'])) {
            $fotoPath = $this->saveBase64Image(
                $validated['foto_base64'],
                "absensi/{$kegiatan->kode_kegiatan}/foto",
                $pegawai->nip
            );
        }

        $ttdPath = $this->saveBase64Image(
            $validated['ttd_base64'],
            "absensi/{$kegiatan->kode_kegiatan}/ttd",
            $pegawai->nip
        );

        $absensi = Absensi::create([
            'kegiatan_id' => $kegiatan->id,
            'pegawai_id' => $pegawai->id,
            'waktu_absen' => Carbon::now('Asia/Jakarta'),
            'jarak_meter' => $jarak,
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'dalam_radius' => $dalamRadius,
            'metode_foto' => $kegiatan->aktif_foto ? $validated['metode_foto'] : 'Tanpa Foto',
            'foto_path' => $fotoPath,
            'ttd_path' => $ttdPath,
        ]);

        return response()->json([
            'message' => 'Absensi berhasil disimpan!',
            'data' => $absensi,
        ], 201);
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return (int) round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    private function saveBase64Image(string $base64, string $folder, string $prefix): string
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            abort(422, 'Format gambar base64 tidak valid.');
        }

        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode(substr($base64, strpos($base64, ',') + 1), true);
        if ($binary === false) {
            abort(422, 'Gagal memproses file gambar.');
        }

        $filename = "{$folder}/{$prefix}_" . Str::random(8) . ".{$ext}";
        Storage::disk('public')->put($filename, $binary);

        return $filename;
    }
}