<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAbsensiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@kemenagnganjuk.go.id'],
            [
                'name' => 'Admin Kemenag Kab. Nganjuk',
                'password' => Hash::make('KemenagNganjuk2026!'),
            ]
        );

        // 2. Data Pegawai Contoh
        $pegawais = [
            [
                'nip' => '199806082025051008',
                'nama' => 'Kateno',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'satuan_kerja' => 'Seksi Pendidikan Madrasah',
            ],
            [
                'nip' => '198503122010011005',
                'nama' => 'Ahmad Fauzi, S.Ag., M.Pd.I',
                'jabatan' => 'Kepala Seksi Bimas Islam',
                'satuan_kerja' => 'Seksi Bimbingan Masyarakat Islam',
            ],
            [
                'nip' => '199207202019032014',
                'nama' => 'Siti Aminah, S.Kom',
                'jabatan' => 'Pranata Komputer Terampil',
                'satuan_kerja' => 'Subbagian Tata Usaha',
            ],
            [
                'nip' => '197911042005011003',
                'nama' => 'Drs. H. Budi Santoso, M.Pd',
                'jabatan' => 'Pengawas Madrasah Ahli Madya',
                'satuan_kerja' => 'Pokjawas Madrasah',
            ],
        ];

        foreach ($pegawais as $item) {
            Pegawai::updateOrCreate(['nip' => $item['nip']], $item);
        }

        // 3. Data Kegiatan Contoh (kode_kegiatan acak & unik)
        if (!Kegiatan::where('nama', 'Apel Pagi & Pembinaan Pegawai')->exists()) {
            do {
                $kodeContoh = 'KEG-' . strtoupper(Str::random(8));
            } while (Kegiatan::where('kode_kegiatan', $kodeContoh)->exists());

            Kegiatan::create([
                'kode_kegiatan' => $kodeContoh,
                'nama' => 'Apel Pagi & Pembinaan Pegawai',
                'keterangan' => 'Silakan isi data kehadiran dengan benar',
                'tanggal' => now('Asia/Jakarta')->toDateString(),
                'jam_mulai' => '06:00',
                'jam_selesai' => '23:59',
                'lokasi' => 'Alun-Alun Nganjuk',
                'lat' => -7.6051000,
                'lng' => 111.9035000,
                'radius' => 100,
                'status' => 'Aktif',
                'aktif_foto' => true,
                'validasi_gps' => true,
            ]);
        }
    }
}