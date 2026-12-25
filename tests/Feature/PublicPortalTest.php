<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dapat_diakses_dan_menampilkan_informasi_institusi(): void
    {
        SiteProfile::factory()->create([
            'institution_name' => 'Institut Seni dan Budaya',
            'vision' => 'Visi unik institusi untuk pengujian.',
        ]);
        $artwork = Artwork::factory()->create(['title' => 'Karya Unggulan Uji']);
        Exhibition::factory()->create(['title' => 'Agenda Uji Mendatang']);
        News::factory()->create(['title' => 'Berita Uji Terbaru']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Institut Seni dan Budaya');
        $response->assertSee('Karya Unggulan Uji');
        $response->assertSee('Agenda Uji Mendatang');
        $response->assertSee('Berita Uji Terbaru');
        $response->assertSee('Visi unik institusi untuk pengujian.');
    }

    public function test_halaman_galeri_hanya_menampilkan_karya_published(): void
    {
        $published = Artwork::factory()->create([
            'title' => 'Lukisan Terpublikasi',
            'category' => 'Seni Lukis',
            'status' => 'published',
        ]);
        $draft = Artwork::factory()->draft()->create([
            'title' => 'Karya Masih Draft',
            'category' => 'Seni Lukis',
        ]);

        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertSee($published->title);
        $response->assertDontSee($draft->title);

        $this->get('/galeri/'.$published->slug)->assertOk()->assertSee($published->title);
        $this->get('/galeri/'.$draft->slug)->assertNotFound();
    }

    public function test_galeri_dapat_dicari_difilter_kategori_dan_dipaginasi(): void
    {
        Artwork::factory()->count(10)->create(['category' => 'Seni Lukis', 'status' => 'published']);
        $painting = Artwork::factory()->create([
            'title' => 'Lukisan Kategori Lain',
            'category' => 'Seni Lukis',
            'status' => 'published',
        ]);
        $photo = Artwork::factory()->create([
            'title' => 'Potret Pasar Tradisional',
            'creator' => 'Nadia Kusuma',
            'category' => 'Fotografi',
            'status' => 'published',
        ]);

        $this->get('/galeri?q=Nadia')->assertOk()->assertSee('Potret Pasar Tradisional')->assertDontSee('Lukisan Kategori Lain');
        $this->get('/galeri?category=Fotografi')
            ->assertOk()
            ->assertSee('Potret Pasar Tradisional')
            ->assertDontSee($painting->title);

        $pageOne = $this->get('/galeri');
        $pageOne->assertOk();
        $pageOne->assertSee('page=2', false);

        $this->get('/galeri?page=2')->assertOk();
    }

    public function test_agenda_pameran_menampilkan_status_waktu_dan_filter(): void
    {
        $upcoming = Exhibition::factory()->create(['title' => 'Pameran Akan Datang', 'status' => 'published']);
        $ongoing = Exhibition::factory()->ongoing()->create(['title' => 'Pameran Berlangsung', 'status' => 'published']);
        $completed = Exhibition::factory()->completed()->create(['title' => 'Pameran Selesai', 'status' => 'published']);
        $draft = Exhibition::factory()->draft()->create(['title' => 'Agenda Draft Tersembunyi']);

        $this->get('/agenda')
            ->assertOk()
            ->assertSee('Pameran Akan Datang')
            ->assertSee('Pameran Berlangsung')
            ->assertSee('Pameran Selesai')
            ->assertDontSee('Agenda Draft Tersembunyi')
            ->assertSee('Upcoming')
            ->assertSee('Ongoing')
            ->assertSee('Completed');

        $this->get('/agenda?status=upcoming')
            ->assertOk()
            ->assertSee('Pameran Akan Datang')
            ->assertDontSee('Pameran Berlangsung');

        $this->get('/agenda?q=Berlangsung')->assertOk()->assertSee('Pameran Berlangsung');
        $this->get('/agenda/'.$upcoming->slug)->assertOk()->assertSee('Pameran Akan Datang');
        $this->get('/agenda/'.$draft->slug)->assertNotFound();
    }

    public function test_profil_program_studi_fasilitas_berita_dan_pengumuman_tampil(): void
    {
        SiteProfile::factory()->create([
            'institution_name' => 'Institut Seni dan Budaya',
            'vision' => 'Visi besar seni budaya.',
            'mission' => "Misi pertama pengujian.\nMisi kedua pengujian.",
            'welcome_message' => 'Sambutan hangat untuk pengunjung.',
        ]);
        $program = StudyProgram::factory()->create(['name' => 'Seni Rupa Uji']);
        $facility = Facility::factory()->create(['name' => 'Galeri Utama Uji']);
        $news = News::factory()->create(['title' => 'Berita Publik Uji']);
        $draftNews = News::factory()->draft()->create(['title' => 'Berita Draft Uji']);
        $announcement = Announcement::factory()->create(['title' => 'Pengumuman Publik Uji']);
        $draftAnnouncement = Announcement::factory()->draft()->create(['title' => 'Pengumuman Draft Uji']);

        $this->get('/profil')->assertOk()->assertSee('Visi besar seni budaya.')->assertSee('Misi pertama pengujian.')->assertSee('Sambutan hangat untuk pengunjung.');
        $this->get('/program-studi')->assertOk()->assertSee('Seni Rupa Uji');
        $this->get('/program-studi/'.$program->slug)->assertOk()->assertSee('Seni Rupa Uji');
        $this->get('/fasilitas')->assertOk()->assertSee('Galeri Utama Uji');
        $this->get('/berita')->assertOk()->assertSee('Berita Publik Uji')->assertDontSee('Berita Draft Uji');
        $this->get('/berita/'.$news->slug)->assertOk()->assertSee('Berita Publik Uji');
        $this->get('/berita/'.$draftNews->slug)->assertNotFound();
        $this->get('/berita?q=Publik')->assertOk()->assertSee('Berita Publik Uji');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Publik Uji')->assertDontSee('Pengumuman Draft Uji');
        $this->get('/pengumuman/'.$announcement->slug)->assertOk();
        $this->get('/pengumuman/'.$draftAnnouncement->slug)->assertNotFound();
        $this->get('/kontak')->assertOk()->assertSee('Hubungi Institut Seni dan Budaya');
    }
}
