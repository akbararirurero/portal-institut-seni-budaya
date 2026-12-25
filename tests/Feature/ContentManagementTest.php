<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_admin_dapat_mengelola_berita_dan_published_at_terisi_otomatis(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Berita Baru Kampus',
            'content' => 'Isi berita kampus yang cukup panjang untuk lolos validasi server side.',
            'author' => 'Tim Redaksi',
            'status' => 'published',
            'image' => UploadedFile::fake()->create('berita.jpg', 200, 'image/jpeg'),
        ])->assertRedirect('/admin/berita');

        $news = News::firstOrFail();
        $this->assertSame('berita-baru-kampus', $news->slug);
        $this->assertNotNull($news->published_at);
        Storage::disk('public')->assertExists($news->image);

        $this->actingAs($admin)->put('/admin/berita/'.$news->id, [
            'title' => 'Berita Baru Kampus Diperbarui',
            'content' => 'Isi berita yang sudah diperbarui dan tetap memenuhi panjang minimal validasi.',
            'author' => 'Tim Redaksi',
            'status' => 'published',
            'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
        ])->assertRedirect('/admin/berita');

        $this->assertDatabaseHas('news', ['id' => $news->id, 'title' => 'Berita Baru Kampus Diperbarui']);

        $this->actingAs($admin)->delete('/admin/berita/'.$news->id)->assertRedirect('/admin/berita');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_validasi_berita_dan_pengumuman_berjalan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from('/admin/berita/create')->post('/admin/berita', [
            'title' => '',
            'content' => 'pendek',
            'author' => '',
            'status' => 'salah',
        ])->assertSessionHasErrors(['title', 'content', 'author', 'status']);

        $this->actingAs($admin)->from('/admin/pengumuman/create')->post('/admin/pengumuman', [
            'title' => '',
            'content' => 'abc',
            'status' => 'salah',
        ])->assertSessionHasErrors(['title', 'content', 'status']);
    }

    public function test_admin_dapat_mengelola_pengumuman(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/pengumuman', [
            'title' => 'Pengumuman Jadwal Ujian',
            'content' => 'Ujian tengah semester dilaksanakan mulai pekan depan sesuai jadwal masing-masing.',
            'status' => 'published',
        ])->assertRedirect('/admin/pengumuman');

        $announcement = Announcement::firstOrFail();
        $this->assertSame('pengumuman-jadwal-ujian', $announcement->slug);
        $this->assertNotNull($announcement->published_at);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk();

        $this->actingAs($admin)->put('/admin/pengumuman/'.$announcement->id, [
            'title' => 'Pengumuman Jadwal Ujian Diperbarui',
            'content' => 'Jadwal ujian tengah semester mengalami perubahan ruang kelas.',
            'status' => 'draft',
        ])->assertRedirect('/admin/pengumuman');

        $this->get('/pengumuman/'.$announcement->slug)->assertNotFound();

        $this->actingAs($admin)->delete('/admin/pengumuman/'.$announcement->id)->assertRedirect('/admin/pengumuman');
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dapat_memperbarui_profil_institusi(): void
    {
        $admin = User::factory()->admin()->create();
        $profile = SiteProfile::factory()->create();

        $this->actingAs($admin)->put('/admin/profil', [
            'institution_name' => 'Institut Seni dan Budaya Baru',
            'description' => 'Deskripsi baru institusi.',
            'history' => 'Sejarah baru institusi seni budaya.',
            'vision' => 'Visi baru yang inspiratif.',
            'mission' => "Misi baru pertama.\nMisi baru kedua.",
            'welcome_message' => 'Sambutan baru pimpinan.',
            'contact_email' => 'halo@institutsenibudaya.ac.id',
            'contact_phone' => '(022) 9999 8888',
            'address' => 'Jalan Seni Baru No. 10, Bandung',
        ])->assertRedirect('/admin/profil');

        $this->assertDatabaseHas('site_profiles', [
            'id' => $profile->id,
            'institution_name' => 'Institut Seni dan Budaya Baru',
            'vision' => 'Visi baru yang inspiratif.',
        ]);

        $this->get('/profil')->assertOk()->assertSee('Institut Seni dan Budaya Baru')->assertSee('Misi baru kedua.');
    }

    public function test_admin_dapat_crud_program_studi_dan_fasilitas(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/program-studi', [
            'name' => 'Seni Digital Baru',
            'description' => 'Program studi seni digital yang mempelajari media interaktif dan kreativitas berbasis teknologi.',
            'image' => UploadedFile::fake()->create('prodi.jpg', 150, 'image/jpeg'),
        ])->assertRedirect('/admin/program-studi');

        $program = StudyProgram::firstOrFail();
        $this->assertSame('seni-digital-baru', $program->slug);
        Storage::disk('public')->assertExists($program->image);

        $this->actingAs($admin)->put('/admin/program-studi/'.$program->id, [
            'name' => 'Seni Digital Terbaru',
            'description' => 'Deskripsi program studi seni digital yang telah diperbarui untuk pengujian.',
        ])->assertRedirect('/admin/program-studi');
        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'name' => 'Seni Digital Terbaru']);

        $this->actingAs($admin)->delete('/admin/program-studi/'.$program->id)->assertRedirect('/admin/program-studi');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        $this->actingAs($admin)->post('/admin/fasilitas', [
            'name' => 'Studio Rekaman Baru',
            'description' => 'Studio rekaman dengan peralatan audio profesional untuk kegiatan praktik musik mahasiswa.',
        ])->assertRedirect('/admin/fasilitas');

        $facility = Facility::firstOrFail();
        $this->assertSame('studio-rekaman-baru', $facility->slug);

        $this->actingAs($admin)->put('/admin/fasilitas/'.$facility->id, [
            'name' => 'Studio Rekaman Profesional',
            'description' => 'Deskripsi studio rekaman profesional yang telah diperbarui untuk pengujian.',
        ])->assertRedirect('/admin/fasilitas');
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Studio Rekaman Profesional']);

        $this->actingAs($admin)->delete('/admin/fasilitas/'.$facility->id)->assertRedirect('/admin/fasilitas');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_pengguna_dapat_memperbarui_pengaturan_akun(): void
    {
        $editor = User::factory()->editor()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@institutsenibudaya.test',
        ]);

        $this->actingAs($editor)->put('/admin/akun', [
            'name' => 'Nama Baru',
            'email' => 'baru@institutsenibudaya.test',
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect('/admin/akun');

        $editor->refresh();
        $this->assertSame('Nama Baru', $editor->name);
        $this->assertSame('baru@institutsenibudaya.test', $editor->email);
        $this->assertTrue(Hash::check('passwordbaru123', $editor->password));
    }

    public function test_pengaturan_akun_menolak_password_saat_ini_yang_salah(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->from('/admin/akun')->put('/admin/akun', [
            'name' => $editor->name,
            'email' => $editor->email,
            'current_password' => 'password-salah',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $editor->fresh()->password));
    }
}
