<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtworkManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Lukisan Senja di Pelabuhan',
            'creator' => 'Ayu Lestari',
            'category' => 'Seni Lukis',
            'year' => 2025,
            'description' => 'Lukisan cat minyak yang menangkap suasana senja di pelabuhan tradisional.',
            'status' => 'published',
        ], $overrides);
    }

    public function test_admin_dapat_menambahkan_karya_seni(): void
    {
        $admin = User::factory()->admin()->create();
        $image = UploadedFile::fake()->create('karya.jpg', 300, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/galeri', $this->validPayload([
            'image' => $image,
        ]));

        $response->assertRedirect();
        $this->assertDatabaseHas('artworks', [
            'title' => 'Lukisan Senja di Pelabuhan',
            'slug' => 'lukisan-senja-di-pelabuhan',
            'creator' => 'Ayu Lestari',
            'category' => 'Seni Lukis',
            'year' => 2025,
            'status' => 'published',
        ]);

        $artwork = Artwork::firstOrFail();
        $this->assertNotNull($artwork->image);
        Storage::disk('public')->assertExists($artwork->image);

        $this->get('/galeri/'.$artwork->slug)->assertOk()->assertSee('Lukisan Senja di Pelabuhan');
    }

    public function test_editor_dapat_menambahkan_karya_seni(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/galeri', $this->validPayload([
            'title' => 'Karya Editor',
        ]))->assertRedirect();

        $this->assertDatabaseHas('artworks', ['title' => 'Karya Editor', 'slug' => 'karya-editor']);
    }

    public function test_validasi_form_karya_seni_berjalan(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->from('/admin/galeri/create')->post('/admin/galeri', [
            'title' => '',
            'creator' => '',
            'category' => 'Kategori Tidak Ada',
            'year' => 'bukan-angka',
            'description' => 'pendek',
            'status' => 'arsip',
        ]);

        $response->assertRedirect('/admin/galeri/create');
        $response->assertSessionHasErrors(['title', 'creator', 'category', 'year', 'description', 'status']);
        $this->assertDatabaseCount('artworks', 0);
    }

    public function test_validasi_tahun_dan_gambar_karya_seni(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->from('/admin/galeri/create')->post('/admin/galeri', $this->validPayload([
            'year' => 1800,
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors(['year', 'image']);
        $this->assertDatabaseCount('artworks', 0);
    }

    public function test_slug_karya_otomatis_unik_untuk_judul_yang_sama(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/galeri', $this->validPayload())->assertRedirect();
        $this->actingAs($admin)->post('/admin/galeri', $this->validPayload())->assertRedirect();

        $slugs = Artwork::orderBy('id')->pluck('slug')->all();
        $this->assertSame(['lukisan-senja-di-pelabuhan', 'lukisan-senja-di-pelabuhan-2'], $slugs);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_karya_seni(): void
    {
        $admin = User::factory()->admin()->create();
        $artwork = Artwork::factory()->create([
            'title' => 'Judul Lama',
            'status' => 'draft',
            'image' => 'artworks/lama.jpg',
        ]);

        $this->actingAs($admin)->put('/admin/galeri/'.$artwork->id, $this->validPayload([
            'title' => 'Judul Baru',
            'category' => 'Seni Digital',
            'status' => 'published',
        ]))->assertRedirect('/admin/galeri/'.$artwork->id);

        $artwork->refresh();
        $this->assertSame('Judul Baru', $artwork->title);
        $this->assertSame('Seni Digital', $artwork->category);
        $this->assertSame('published', $artwork->status);
        $this->assertSame('judul-lama', $artwork->slug);

        $this->get('/galeri/'.$artwork->slug)->assertOk();

        $this->actingAs($admin)->delete('/admin/galeri/'.$artwork->id)->assertRedirect('/admin/galeri');
        $this->assertDatabaseMissing('artworks', ['id' => $artwork->id]);
    }

    public function test_karya_draft_tidak_tampil_di_halaman_publik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/galeri', $this->validPayload([
            'title' => 'Karya Rahasia Draft',
            'status' => 'draft',
        ]))->assertRedirect();

        $artwork = Artwork::firstOrFail();
        $this->get('/galeri')->assertOk()->assertDontSee('Karya Rahasia Draft');
        $this->get('/galeri/'.$artwork->slug)->assertNotFound();
        $this->actingAs($admin)->get('/admin/galeri')->assertOk()->assertSee('Karya Rahasia Draft');
    }

    public function test_halaman_kelola_galeri_menampilkan_pagination(): void
    {
        $admin = User::factory()->admin()->create();
        Artwork::factory()->count(10)->create();

        $this->actingAs($admin)->get('/admin/galeri')->assertOk()->assertSee('page=2', false);
    }
}
