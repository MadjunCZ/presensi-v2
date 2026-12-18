<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\Pegawai;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AbsensiPublicAndLaporanTest extends TestCase
{
    use RefreshDatabase;

    /** PNG 1x1 valid dalam bentuk base64 untuk simulasi foto & TTD */
    private const SAMPLE_PNG_BASE64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private function createActiveKegiatan(array $overrides = []): Kegiatan
    {
        return Kegiatan::create(array_merge([
            'kode_kegiatan' => 'KEG-AKTIF01',
            'nama' => 'Apel Pagi Kemenag',
            'keterangan' => 'Isi kehadiran dengan benar',
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
            'jam_mulai' => '00:00',
            'jam_selesai' => '23:59',
            'lokasi' => 'Alun-Alun Nganjuk',
            'lat' => -7.6051,
            'lng' => 111.9035,
            'radius' => 100,
            'status' => 'Aktif',
            'aktif_foto' => true,
            'validasi_gps' => true,
        ], $overrides));
    }

    public function test_halaman_form_publik_menampilkan_status_link_sesuai_kegiatan(): void
    {
        $aktif = $this->createActiveKegiatan();
        $this->get("/absen/{$aktif->kode_kegiatan}")
            ->assertStatus(200)
            ->assertViewHas('linkState', 'ACTIVE');

        $terjadwal = $this->createActiveKegiatan([
            'kode_kegiatan' => 'KEG-SOON01',
            'status' => 'Terjadwal',
        ]);
        $this->get("/absen/{$terjadwal->kode_kegiatan}")
            ->assertStatus(200)
            ->assertViewHas('linkState', 'UPCOMING');

        $selesai = $this->createActiveKegiatan([
            'kode_kegiatan' => 'KEG-DONE01',
            'status' => 'Selesai',
        ]);
        $this->get("/absen/{$selesai->kode_kegiatan}")
            ->assertStatus(200)
            ->assertViewHas('linkState', 'ENDED');

        $this->get('/absen/KEG-TIDAK-ADA')
            ->assertStatus(200)
            ->assertViewHas('linkState', 'NOT_FOUND');
    }

    public function test_lookup_nip_pegawai_ditemukan_dan_tidak_ditemukan(): void
    {
        Pegawai::create([
            'nip' => '199806082025051008',
            'nama' => 'Kateno',
            'jabatan' => 'Pranata Komputer',
            'satuan_kerja' => 'Seksi Pendma',
        ]);

        $this->getJson('/api/pegawai/lookup/199806082025051008')
            ->assertStatus(200)
            ->assertJsonPath('found', true)
            ->assertJsonPath('data.nama', 'Kateno');

        $this->getJson('/api/pegawai/lookup/111111111111111111')
            ->assertStatus(404)
            ->assertJsonPath('found', false);
    }

    public function test_peserta_berhasil_absen_dalam_radius_dan_tolak_absen_ganda(): void
    {
        Storage::fake('public');

        $kegiatan = $this->createActiveKegiatan();
        $pegawai = Pegawai::create([
            'nip' => '199806082025051008',
            'nama' => 'Kateno',
            'jabatan' => 'Pranata Komputer',
            'satuan_kerja' => 'Seksi Pendma',
        ]);

        $payload = [
            'nip' => $pegawai->nip,
            'lat' => -7.60512, // ~2 meter dari titik kegiatan
            'lng' => 111.90351,
            'metode_foto' => 'Selfie GPS',
            'foto_base64' => self::SAMPLE_PNG_BASE64,
            'ttd_base64' => self::SAMPLE_PNG_BASE64,
        ];

        $res = $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", $payload);
        $res->assertStatus(201);

        $absensi = Absensi::first();
        $this->assertNotNull($absensi);
        $this->assertTrue($absensi->dalam_radius);
        Storage::disk('public')->assertExists($absensi->foto_path);
        Storage::disk('public')->assertExists($absensi->ttd_path);

        // Kirim ulang oleh pegawai yang sama pada kegiatan sama -> harus ditolak 409 Conflict
        $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", $payload)
            ->assertStatus(409);
    }

    public function test_absen_ditolak_jika_gps_di_luar_radius(): void
    {
        Storage::fake('public');

        $kegiatan = $this->createActiveKegiatan(['radius' => 100]);
        $pegawai = Pegawai::create([
            'nip' => '198503122010011005',
            'nama' => 'Ahmad Fauzi',
            'jabatan' => 'Kasi Bimas',
            'satuan_kerja' => 'Bimas Islam',
        ]);

        $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", [
            'nip' => $pegawai->nip,
            'lat' => -7.6200, // ~1.6 km dari Alun-Alun Nganjuk
            'lng' => 111.9200,
            'metode_foto' => 'Selfie GPS',
            'foto_base64' => self::SAMPLE_PNG_BASE64,
            'ttd_base64' => self::SAMPLE_PNG_BASE64,
        ])->assertStatus(422);

        $this->assertDatabaseCount('absensis', 0);
    }

    public function test_absen_berhasil_dari_mana_saja_jika_validasi_gps_dan_foto_nonaktif(): void
    {
        Storage::fake('public');

        $kegiatan = $this->createActiveKegiatan([
            'kode_kegiatan' => 'KEG-REMOTE01',
            'aktif_foto' => false,
            'validasi_gps' => false,
        ]);
        $pegawai = Pegawai::create([
            'nip' => '199207202019032014',
            'nama' => 'Siti Aminah',
            'jabatan' => 'Prakom Terampil',
            'satuan_kerja' => 'Subbagian TU',
        ]);

        $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", [
            'nip' => $pegawai->nip,
            'lat' => null,
            'lng' => null,
            'metode_foto' => 'Tanpa Foto',
            'foto_base64' => null,
            'ttd_base64' => self::SAMPLE_PNG_BASE64,
        ])->assertStatus(201);

        $this->assertDatabaseHas('absensis', [
            'kegiatan_id' => $kegiatan->id,
            'pegawai_id' => $pegawai->id,
            'metode_foto' => 'Tanpa Foto',
        ]);
    }

    public function test_absen_ditolak_jika_kegiatan_sudah_selesai(): void
    {
        $kegiatan = $this->createActiveKegiatan([
            'kode_kegiatan' => 'KEG-CLOSED01',
            'status' => 'Selesai',
        ]);
        $pegawai = Pegawai::create([
            'nip' => '197911042005011003',
            'nama' => 'Budi Santoso',
            'jabatan' => 'Pengawas',
            'satuan_kerja' => 'Pokjawas',
        ]);

        $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", [
            'nip' => $pegawai->nip,
            'lat' => -7.6051,
            'lng' => 111.9035,
            'metode_foto' => 'Selfie GPS',
            'foto_base64' => self::SAMPLE_PNG_BASE64,
            'ttd_base64' => self::SAMPLE_PNG_BASE64,
        ])->assertStatus(403);
    }

    public function test_api_laporan_admin_mengembalikan_kpi_dan_daftar_pegawai_akurat(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Laporan',
            'email' => 'admin@laporan.local',
            'password' => Hash::make('password123'),
        ]);

        $kegiatan = $this->createActiveKegiatan();
        $p1 = Pegawai::create(['nip' => '199806082025051008', 'nama' => 'Kateno', 'jabatan' => 'Prakom', 'satuan_kerja' => 'Pendma']);
        Pegawai::create(['nip' => '198503122010011005', 'nama' => 'Ahmad Fauzi', 'jabatan' => 'Kasi', 'satuan_kerja' => 'Bimas']);

        $this->postJson("/api/absen/{$kegiatan->kode_kegiatan}", [
            'nip' => $p1->nip,
            'lat' => -7.6051,
            'lng' => 111.9035,
            'metode_foto' => 'Selfie GPS',
            'foto_base64' => self::SAMPLE_PNG_BASE64,
            'ttd_base64' => self::SAMPLE_PNG_BASE64,
        ])->assertStatus(201);

        $this->actingAs($admin)
            ->getJson("/admin/api/laporan/{$kegiatan->id}")
            ->assertStatus(200)
            ->assertJsonPath('kpi.total', 2)
            ->assertJsonPath('kpi.hadir', 1)
            ->assertJsonPath('kpi.belum', 1)
            ->assertJsonPath('kpi.persen', 50)
            ->assertJsonCount(2, 'rows');
    }
}