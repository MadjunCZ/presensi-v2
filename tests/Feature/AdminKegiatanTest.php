<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminKegiatanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_admin_dapat_membuat_dan_melihat_daftar_kegiatan(): void
    {
        $payload = [
            'nama' => 'Apel Pagi ASN Kemenag',
            'keterangan' => 'Wajib hadir tepat waktu',
            'tanggal' => '2026-12-20',
            'jam_mulai' => '07:00',
            'jam_selesai' => '09:00',
            'lokasi' => 'Alun-Alun Nganjuk',
            'lat' => -7.6051,
            'lng' => 111.9035,
            'radius' => 100,
            'status' => 'Aktif',
            'aktif_foto' => true,
            'validasi_gps' => true,
        ];

        $createRes = $this->actingAs($this->admin)
            ->postJson('/admin/api/kegiatan', $payload);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.nama', 'Apel Pagi ASN Kemenag');

        $kode = $createRes->json('data.kode_kegiatan');
        $this->assertStringStartsWith('KEG-', $kode);

        $this->assertDatabaseHas('kegiatans', [
            'kode_kegiatan' => $kode,
            'nama' => 'Apel Pagi ASN Kemenag',
            'lokasi' => 'Alun-Alun Nganjuk',
        ]);

        $this->actingAs($this->admin)
            ->getJson('/admin/api/kegiatan')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_admin_dapat_mengubah_status_dan_opsi_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'kode_kegiatan' => 'KEG-TEST0001',
            'nama' => 'Rapat Koordinasi',
            'tanggal' => '2026-12-20',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'lokasi' => 'Aula Kemenag',
            'lat' => -7.6042,
            'lng' => 111.9012,
            'radius' => 100,
            'status' => 'Aktif',
            'aktif_foto' => true,
            'validasi_gps' => true,
        ]);

        // Toggle status: Aktif -> Terjadwal
        $this->actingAs($this->admin)
            ->patchJson("/admin/api/kegiatan/{$kegiatan->id}/toggle-status")
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'Terjadwal');

        // Toggle opsi aktif_foto: true -> false
        $this->actingAs($this->admin)
            ->patchJson("/admin/api/kegiatan/{$kegiatan->id}/toggle-option", ['field' => 'aktif_foto'])
            ->assertStatus(200)
            ->assertJsonPath('data.aktif_foto', false);

        // Toggle opsi validasi_gps: true -> false
        $this->actingAs($this->admin)
            ->patchJson("/admin/api/kegiatan/{$kegiatan->id}/toggle-option", ['field' => 'validasi_gps'])
            ->assertStatus(200)
            ->assertJsonPath('data.validasi_gps', false);
    }

    public function test_admin_dapat_memperbarui_dan_menghapus_kegiatan(): void
    {
        $kegiatan = Kegiatan::create([
            'kode_kegiatan' => 'KEG-TEST0002',
            'nama' => 'Kegiatan Lama',
            'tanggal' => '2026-12-20',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'lokasi' => 'Lokasi Lama',
            'lat' => -7.6042,
            'lng' => 111.9012,
            'radius' => 100,
            'status' => 'Aktif',
            'aktif_foto' => true,
            'validasi_gps' => true,
        ]);

        $this->actingAs($this->admin)
            ->putJson("/admin/api/kegiatan/{$kegiatan->id}", [
                'nama' => 'Kegiatan Diperbarui',
                'keterangan' => 'Update',
                'tanggal' => '2026-12-21',
                'jam_mulai' => '09:00',
                'jam_selesai' => '15:00',
                'lokasi' => 'Gedung Wanita',
                'lat' => -7.6029,
                'lng' => 111.9061,
                'radius' => 150,
                'status' => 'Terjadwal',
                'aktif_foto' => false,
                'validasi_gps' => true,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.nama', 'Kegiatan Diperbarui');

        $this->actingAs($this->admin)
            ->deleteJson("/admin/api/kegiatan/{$kegiatan->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('kegiatans', ['id' => $kegiatan->id]);
    }
}