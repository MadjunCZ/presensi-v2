<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPegawaiTest extends TestCase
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

    public function test_admin_dapat_menambah_mengedit_dan_menghapus_pegawai(): void
    {
        $res = $this->actingAs($this->admin)->postJson('/admin/api/pegawai', [
            'nip' => '199806082025051008',
            'nama' => 'Kateno',
            'jabatan' => 'Pranata Komputer Ahli Pertama',
            'satuan_kerja' => 'Seksi Pendidikan Madrasah',
        ]);

        $res->assertStatus(201)->assertJsonPath('data.nama', 'Kateno');
        $id = $res->json('data.id');

        $this->actingAs($this->admin)
            ->putJson("/admin/api/pegawai/{$id}", [
                'nip' => '199806082025051008',
                'nama' => 'Kateno, S.Kom',
                'jabatan' => 'Pranata Komputer Ahli Muda',
                'satuan_kerja' => 'Subbagian Tata Usaha',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.nama', 'Kateno, S.Kom');

        $this->actingAs($this->admin)
            ->deleteJson("/admin/api/pegawai/{$id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('pegawais', ['id' => $id]);
    }

    public function test_validasi_nip_harus_18_digit_dan_unik(): void
    {
        // NIP kurang dari 18 digit harus ditolak (422)
        $this->actingAs($this->admin)
            ->postJson('/admin/api/pegawai', [
                'nip' => '12345',
                'nama' => 'Nama Pendek',
                'jabatan' => 'Staf',
                'satuan_kerja' => 'TU',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('nip');

        Pegawai::create([
            'nip' => '198503122010011005',
            'nama' => 'Ahmad Fauzi',
            'jabatan' => 'Kasi Bimas',
            'satuan_kerja' => 'Bimas Islam',
        ]);

        // NIP duplikat harus ditolak (422)
        $this->actingAs($this->admin)
            ->postJson('/admin/api/pegawai', [
                'nip' => '198503122010011005',
                'nama' => 'Duplikat',
                'jabatan' => 'Staf',
                'satuan_kerja' => 'TU',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('nip');
    }

    public function test_admin_dapat_impor_batch_pegawai_mode_update_dan_skip(): void
    {
        Pegawai::create([
            'nip' => '199806082025051008',
            'nama' => 'Nama Lama',
            'jabatan' => 'Jabatan Lama',
            'satuan_kerja' => 'Satker Lama',
        ]);

        // Mode skip: NIP lama dilewati, NIP baru ditambahkan
        $this->actingAs($this->admin)
            ->postJson('/admin/api/pegawai/import', [
                'dup_mode' => 'skip',
                'rows' => [
                    [
                        'nip' => '199806082025051008',
                        'nama' => 'Nama Baru Diabaikan',
                        'jabatan' => 'Baru',
                        'satuan_kerja' => 'Baru',
                    ],
                    [
                        'nip' => '199207202019032014',
                        'nama' => 'Siti Aminah',
                        'jabatan' => 'Prakom Terampil',
                        'satuan_kerja' => 'Subbagian TU',
                    ],
                ],
            ])
            ->assertStatus(200)
            ->assertJsonPath('added', 1)
            ->assertJsonPath('updated', 0);

        $this->assertDatabaseHas('pegawais', ['nip' => '199806082025051008', 'nama' => 'Nama Lama']);

        // Mode update: NIP lama diperbarui
        $this->actingAs($this->admin)
            ->postJson('/admin/api/pegawai/import', [
                'dup_mode' => 'update',
                'rows' => [
                    [
                        'nip' => '199806082025051008',
                        'nama' => 'Nama Baru Diperbarui',
                        'jabatan' => 'Jabatan Baru',
                        'satuan_kerja' => 'Satker Baru',
                    ],
                ],
            ])
            ->assertStatus(200)
            ->assertJsonPath('added', 0)
            ->assertJsonPath('updated', 1);

        $this->assertDatabaseHas('pegawais', ['nip' => '199806082025051008', 'nama' => 'Nama Baru Diperbarui']);
    }

    public function test_admin_dapat_bulk_delete_pegawai(): void
    {
        Pegawai::create(['nip' => '199806082025051008', 'nama' => 'A', 'jabatan' => 'J', 'satuan_kerja' => 'S']);
        Pegawai::create(['nip' => '198503122010011005', 'nama' => 'B', 'jabatan' => 'J', 'satuan_kerja' => 'S']);
        Pegawai::create(['nip' => '199207202019032014', 'nama' => 'C', 'jabatan' => 'J', 'satuan_kerja' => 'S']);

        $this->actingAs($this->admin)
            ->postJson('/admin/api/pegawai/bulk-delete', [
                'nips' => ['199806082025051008', '198503122010011005'],
            ])
            ->assertStatus(200);

        $this->assertDatabaseCount('pegawais', 1);
        $this->assertDatabaseHas('pegawais', ['nip' => '199207202019032014']);
    }
}