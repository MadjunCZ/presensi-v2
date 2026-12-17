<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminKegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::withCount('absensis')
            ->latest('tanggal')
            ->latest('id')
            ->get();

        return response()->json(['data' => $kegiatans]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'radius' => ['required', 'integer', 'min:25', 'max:5000'],
            'status' => ['required', 'in:Aktif,Terjadwal,Selesai'],
            'aktif_foto' => ['boolean'],
            'validasi_gps' => ['boolean'],
        ]);

        // Generate kode kegiatan acak 8 karakter & pastikan unik di database
        do {
            $kode = 'KEG-' . strtoupper(Str::random(8));
        } while (Kegiatan::where('kode_kegiatan', $kode)->exists());

        $data['kode_kegiatan'] = $kode;
        $data['aktif_foto'] = $request->boolean('aktif_foto', true);
        $data['validasi_gps'] = $request->boolean('validasi_gps', true);

        $kegiatan = Kegiatan::create($data);

        return response()->json([
            'message' => 'Kegiatan berhasil dibuat.',
            'data' => $kegiatan,
        ], 201);
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['required', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'radius' => ['required', 'integer', 'min:25', 'max:5000'],
            'status' => ['required', 'in:Aktif,Terjadwal,Selesai'],
            'aktif_foto' => ['boolean'],
            'validasi_gps' => ['boolean'],
        ]);

        $kegiatan->update($data);

        return response()->json([
            'message' => 'Kegiatan berhasil diperbarui.',
            'data' => $kegiatan,
        ]);
    }

    public function toggleOption(Request $request, Kegiatan $kegiatan)
    {
        $field = $request->validate([
            'field' => ['required', 'in:aktif_foto,validasi_gps'],
        ])['field'];

        $kegiatan->update([$field => !$kegiatan->{$field}]);

        return response()->json(['data' => $kegiatan]);
    }

    public function toggleStatus(Kegiatan $kegiatan)
    {
        $order = ['Aktif', 'Terjadwal', 'Selesai'];
        $currentIndex = array_search($kegiatan->status, $order, true);
        $next = $order[(($currentIndex === false ? 0 : $currentIndex) + 1) % count($order)];

        $kegiatan->update(['status' => $next]);

        return response()->json(['data' => $kegiatan]);
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();

        return response()->json(['message' => 'Kegiatan berhasil dihapus.']);
    }
}