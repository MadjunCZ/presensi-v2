<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPegawaiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Pegawai::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => ['required', 'digits:18', 'unique:pegawais,nip'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'satuan_kerja' => ['required', 'string', 'max:255'],
        ]);

        $pegawai = Pegawai::create($data);

        return response()->json([
            'message' => 'Pegawai berhasil ditambahkan.',
            'data' => $pegawai,
        ], 201);
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $data = $request->validate([
            'nip' => ['required', 'digits:18', Rule::unique('pegawais', 'nip')->ignore($pegawai->id)],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'satuan_kerja' => ['required', 'string', 'max:255'],
        ]);

        $pegawai->update($data);

        return response()->json([
            'message' => 'Data pegawai berhasil diperbarui.',
            'data' => $pegawai,
        ]);
    }

    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();

        return response()->json(['message' => 'Pegawai berhasil dihapus.']);
    }

    public function bulkDelete(Request $request)
    {
        $nips = $request->validate([
            'nips' => ['required', 'array', 'min:1'],
            'nips.*' => ['string'],
        ])['nips'];

        $deleted = Pegawai::whereIn('nip', $nips)->delete();

        return response()->json(['message' => "{$deleted} pegawai berhasil dihapus."]);
    }

    /**
     * Endpoint penerima hasil parsing SheetJS dari modal Impor XLSX.
     */
    public function importBatch(Request $request)
    {
        $validated = $request->validate([
            'dup_mode' => ['required', 'in:update,skip'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.nip' => ['required', 'digits:18'],
            'rows.*.nama' => ['required', 'string'],
            'rows.*.jabatan' => ['required', 'string'],
            'rows.*.satuan_kerja' => ['required', 'string'],
        ]);

        $added = 0;
        $updated = 0;

        foreach ($validated['rows'] as $row) {
            $existing = Pegawai::where('nip', $row['nip'])->first();
            if ($existing) {
                if ($validated['dup_mode'] === 'update') {
                    $existing->update([
                        'nama' => $row['nama'],
                        'jabatan' => $row['jabatan'],
                        'satuan_kerja' => $row['satuan_kerja'],
                    ]);
                    $updated++;
                }
            } else {
                Pegawai::create($row);
                $added++;
            }
        }

        return response()->json([
            'message' => "Impor selesai: {$added} baru, {$updated} diperbarui.",
            'added' => $added,
            'updated' => $updated,
        ]);
    }
}