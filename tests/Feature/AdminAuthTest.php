<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Kemenag Nganjuk',
            'email' => 'admin@kemenagnganjuk.go.id',
            'password' => Hash::make('KemenagNganjuk2026!'),
        ]);
    }

    public function test_guest_diarahkan_ke_login_saat_akses_panel_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->getJson('/admin/api/kegiatan')->assertStatus(401);
    }

    public function test_halaman_login_admin_dapat_diakses(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('Login Admin Absensi');
    }

    public function test_admin_dapat_login_dengan_kredensial_valid(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'KemenagNganjuk2026!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_gagal_login_jika_password_salah(): void
    {
        $admin = $this->createAdmin();

        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'PasswordSalah123',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_dapat_logout(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}