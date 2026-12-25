<?php

namespace Tests\Feature;

use App\Models\Exhibition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExhibitionManagementTest extends TestCase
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
            'title' => 'Pameran Suara Nusantara',
            'theme' => 'Dialektika tradisi dan bunyi kontemporer',
            'description' => 'Pameran yang menampilkan karya seni bunyi, instalasi, dan pertunjukan musik kontemporer.',
            'location' => 'Galeri Utama Institut Seni dan Budaya',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'status' => 'published',
        ], $overrides);
    }

    public function test_admin_dapat_membuat_agenda_pameran(): void
    {
        $admin = User::factory()->admin()->create();
        $poster = UploadedFile::fake()->create('poster.jpg', 250, 'image/jpeg');

        $response = $this->actingAs($admin)->post('/admin/agenda', $this->validPayload(['poster' => $poster]));

        $response->assertRedirect();
        $this->assertDatabaseHas('exhibitions', [
            'title' => 'Pameran Suara Nusantara',
            'slug' => 'pameran-suara-nusantara',
            'theme' => 'Dialektika tradisi dan bunyi kontemporer',
            'location' => 'Galeri Utama Institut Seni dan Budaya',
            'status' => 'published',
        ]);

        $exhibition = Exhibition::firstOrFail();
        $this->assertNotNull($exhibition->poster);
        Storage::disk('public')->assertExists($exhibition->poster);
        $this->get('/agenda/'.$exhibition->slug)->assertOk()->assertSee('Pameran Suara Nusantara');
    }

    public function test_editor_dapat_membuat_agenda_pameran(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/agenda', $this->validPayload())->assertRedirect();
        $this->assertDatabaseHas('exhibitions', ['title' => 'Pameran Suara Nusantara']);
    }

    public function test_validasi_tanggal_selesai_tidak_boleh_sebelum_tanggal_mulai(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->from('/admin/agenda/create')->post('/admin/agenda', $this->validPayload([
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-10',
        ]));

        $response->assertRedirect('/admin/agenda/create');
        $response->assertSessionHasErrors('end_date');
        $this->assertDatabaseCount('exhibitions', 0);
    }

    public function test_validasi_field_wajib_status_dan_poster_agenda(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->from('/admin/agenda/create')->post('/admin/agenda', [
            'title' => '',
            'theme' => '',
            'description' => 'pendek',
            'location' => '',
            'start_date' => 'bukan-tanggal',
            'end_date' => '',
            'status' => 'selesai',
            'poster' => UploadedFile::fake()->create('poster.gif', 100, 'image/gif'),
        ]);

        $response->assertSessionHasErrors(['title', 'theme', 'description', 'location', 'start_date', 'end_date', 'status', 'poster']);
        $this->assertDatabaseCount('exhibitions', 0);
    }

    public function test_slug_agenda_unik_untuk_judul_yang_sama(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/agenda', $this->validPayload())->assertRedirect();
        $this->actingAs($admin)->post('/admin/agenda', $this->validPayload())->assertRedirect();

        $this->assertSame(
            ['pameran-suara-nusantara', 'pameran-suara-nusantara-2'],
            Exhibition::orderBy('id')->pluck('slug')->all()
        );
    }

    public function test_admin_dapat_mengubah_dan_menghapus_agenda(): void
    {
        $admin = User::factory()->admin()->create();
        $exhibition = Exhibition::factory()->create(['title' => 'Agenda Lama']);

        $this->actingAs($admin)->put('/admin/agenda/'.$exhibition->id, $this->validPayload([
            'title' => 'Agenda Diperbarui',
            'status' => 'draft',
        ]))->assertRedirect('/admin/agenda/'.$exhibition->id);

        $exhibition->refresh();
        $this->assertSame('Agenda Diperbarui', $exhibition->title);
        $this->assertSame('draft', $exhibition->status);

        // Draft tidak boleh tampil di publik
        $this->get('/agenda/'.$exhibition->slug)->assertNotFound();
        $this->get('/agenda')->assertOk()->assertDontSee('Agenda Diperbarui');

        $this->actingAs($admin)->delete('/admin/agenda/'.$exhibition->id)->assertRedirect('/admin/agenda');
        $this->assertDatabaseMissing('exhibitions', ['id' => $exhibition->id]);
    }

    public function test_status_waktu_agenda_dihitung_otomatis(): void
    {
        $upcoming = Exhibition::factory()->create(['start_date' => now()->addDays(2), 'end_date' => now()->addDays(4)]);
        $ongoing = Exhibition::factory()->ongoing()->create();
        $completed = Exhibition::factory()->completed()->create();

        $this->assertSame('Upcoming', $upcoming->timeStatus());
        $this->assertSame('Ongoing', $ongoing->timeStatus());
        $this->assertSame('Completed', $completed->timeStatus());
    }
}
