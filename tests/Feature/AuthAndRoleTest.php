<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_diakses(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Dashboard');
    }

    public function test_pengguna_dengan_kredensial_valid_dapat_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@institutsenibudaya.test',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@institutsenibudaya.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Selamat datang');
    }

    public function test_login_dengan_kredensial_tidak_valid_ditolak(): void
    {
        User::factory()->create(['email' => 'editor@institutsenibudaya.test']);

        $this->from('/login')->post('/login', [
            'email' => 'editor@institutsenibudaya.test',
            'password' => 'password-salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_validation_mewajibkan_email_dan_password(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_logout_menghapus_sesi_autentikasi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/galeri')->assertRedirect('/login');
        $this->get('/admin/pengguna')->assertRedirect('/login');
    }

    public function test_editor_mendapat_403_saat_mengakses_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($editor)->get('/admin/pengguna/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/pengguna', [
            'name' => 'User Baru',
            'email' => 'baru@example.test',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($editor)->get('/admin/profil')->assertForbidden();
        $this->actingAs($editor)->get('/admin/program-studi')->assertForbidden();
        $this->actingAs($editor)->get('/admin/fasilitas')->assertForbidden();
    }

    public function test_editor_tetap_dapat_mengakses_modul_konten_yang_diizinkan(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();
        $this->actingAs($editor)->get('/admin/galeri')->assertOk();
        $this->actingAs($editor)->get('/admin/agenda')->assertOk();
        $this->actingAs($editor)->get('/admin/akun')->assertOk();
    }

    public function test_admin_dapat_mengakses_semua_modul_dan_mengelola_pengguna(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/pengguna')->assertOk()->assertSee('Manajemen Pengguna');
        $this->actingAs($admin)->get('/admin/profil')->assertOk();
        $this->actingAs($admin)->get('/admin/program-studi')->assertOk();
        $this->actingAs($admin)->get('/admin/fasilitas')->assertOk();

        $this->actingAs($admin)->post('/admin/pengguna', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@institutsenibudaya.test',
            'role' => 'editor',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/admin/pengguna');

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@institutsenibudaya.test',
            'role' => 'editor',
        ]);

        $newUser = User::where('email', 'editor.baru@institutsenibudaya.test')->firstOrFail();
        $this->actingAs($admin)->put('/admin/pengguna/'.$newUser->id, [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@institutsenibudaya.test',
            'role' => 'admin',
            'password' => '',
        ])->assertRedirect('/admin/pengguna');

        $this->assertDatabaseHas('users', ['id' => $newUser->id, 'name' => 'Editor Diperbarui', 'role' => 'admin']);
        $this->actingAs($admin)->delete('/admin/pengguna/'.$newUser->id)->assertRedirect('/admin/pengguna');
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/pengguna/'.$admin->id)->assertRedirect('/admin/pengguna');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
