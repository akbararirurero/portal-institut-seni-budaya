<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Carbon::setLocale('id');

        User::query()->create([
            'name' => 'Administrator Portal',
            'email' => 'admin@institutsenibudaya.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        User::query()->create([
            'name' => 'Editor Konten',
            'email' => 'editor@institutsenibudaya.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EDITOR,
        ]);

        SiteProfile::query()->create([
            'institution_name' => 'Institut Seni dan Budaya',
            'history' => "Institut Seni dan Budaya berdiri sebagai ruang tumbuh bagi seniman, peneliti, dan penggerak budaya Nusantara. Berawal dari sanggar-sanggar seni yang hidup di kota-kota budaya, institusi ini kemudian berkembang menjadi perguruan tinggi seni yang memadukan tradisi, riset, dan teknologi.\n\nSepanjang perjalanannya, Institut Seni dan Budaya terus membangun ekosistem kreatif yang inklusif. Mahasiswa didorong untuk menggali akar budaya lokal sekaligus merespons isu kontemporer melalui karya seni, pertunjukan, dan riset yang berdampak bagi masyarakat.\n\nHari ini, kampus kami menjadi rumah bagi ribuan mahasiswa dari berbagai daerah dengan semangat yang sama: merawat kebudayaan melalui karya yang jujur dan relevan.",
            'description' => 'Institut Seni dan Budaya adalah perguruan tinggi seni yang berkomitmen melestarikan, mengembangkan, dan mempublikasikan kekayaan seni serta budaya Nusantara secara modern dan berkelanjutan.',
            'vision' => 'Menjadi pusat pendidikan seni dan budaya yang unggul, berkarakter kebangsaan, adaptif terhadap perkembangan teknologi, serta diakui secara nasional dan internasional.',
            'mission' => "Menyelenggarakan pendidikan seni yang berkualitas, humanis, dan berorientasi pada praktik.\nMengembangkan penelitian dan penciptaan karya seni yang menjawab persoalan masyarakat.\nMelestarikan dan mengembangkan warisan budaya Nusantara melalui pendekatan kreatif.\nMembangun kolaborasi dengan industri kreatif, komunitas, dan lembaga kebudayaan.\nMenghadirkan ruang pamer dan pertunjukan yang terbuka bagi publik.",
            'welcome_message' => "Selamat datang di portal resmi Institut Seni dan Budaya. Di sini, seni bukan sekadar objek untuk dipamerkan, melainkan cara untuk berbicara, merawat ingatan, dan merayakan keberagaman.\n\nKami percaya bahwa setiap karya memiliki napas dan ceritanya sendiri. Melalui galeri karya dan agenda pameran, kami mengundang Anda untuk melihat lebih dekat proses kreatif mahasiswa, dosen, dan civitas akademika kami.\n\nTerima kasih telah menjadi bagian dari perjalanan budaya kami.",
            'logo' => null,
            'contact_email' => 'info@institutsenibudaya.ac.id',
            'contact_phone' => '(022) 1234 5678',
            'address' => 'Jalan Budaya Nusantara No. 7, Sukasari, Bandung, Jawa Barat 40152',
        ]);

        $programs = [
            [
                'name' => 'Seni Rupa',
                'description' => "Program Studi Seni Rupa memfasilitasi mahasiswa untuk mengeksplorasi gagasan melalui lukis, patung, grafis, dan kriya. Kurikulum kami menyeimbangkan keterampilan teknis, riset artistik, dan kepekaan terhadap isu sosial-budaya.\n\nMelalui studio yang terbuka, mahasiswa belajar merancang pameran, mengelola portofolio, dan membangun jejaring profesional sejak dini.",
                'image' => 'images/seed/program-1.svg',
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'description' => "Program Studi Desain Komunikasi Visual membekali mahasiswa dengan kemampuan berpikir visual, strategi komunikasi, serta penguasaan media digital. Mahasiswa mengerjakan proyek nyata bersama komunitas dan industri kreatif.\n\nFokus kami mencakup identitas visual, ilustrasi, animasi, fotografi, dan desain pengalaman pengguna.",
                'image' => 'images/seed/program-2.svg',
            ],
            [
                'name' => 'Seni Tari',
                'description' => "Program Studi Seni Tari merawat keberagaman tari tradisional Indonesia sekaligus mendorong lahirnya koreografi baru yang kontekstual. Mahasiswa menempuh pembelajaran praktik gerak, tari tradisi, komposisi, hingga manajemen pertunjukan.\n\nPanggung pertunjukan kampus menjadi laboratorium untuk menguji gagasan dan menyajikan karya kepada publik.",
                'image' => 'images/seed/program-3.svg',
            ],
            [
                'name' => 'Seni Musik',
                'description' => "Program Studi Seni Musik menggali kemewahan musik tradisi, musik klasik, kontemporer, dan industri musik. Mahasiswa dapat memilih jalur minat pada pertunjukan, penciptaan, atau musikologi.\n\nDengan studio rekaman dan ruang latihan yang memadai, mahasiswa berkarya secara mandiri maupun kolaboratif.",
                'image' => 'images/seed/program-4.svg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->create($program);
        }

        $facilities = [
            [
                'name' => 'Galeri Utama',
                'description' => 'Ruang pamer seluas 600 m² dengan pencahayaan museum dan tata akustik yang nyaman untuk pameran karya dua dimensi, tiga dimensi, maupun media baru.',
                'image' => 'images/seed/facility-1.svg',
            ],
            [
                'name' => 'Studio Seni Rupa',
                'description' => 'Studio lukis, patung, grafis, dan kriya yang terbuka bagi mahasiswa untuk bereksperimen, berkarya, serta berdiskusi dengan dosen pembimbing.',
                'image' => 'images/seed/facility-2.svg',
            ],
            [
                'name' => 'Panggung Pertunjukan',
                'description' => 'Teater indoor berkapasitas 500 penonton dengan sistem tata cahaya dan suara profesional untuk pertunjukan tari, musik, dan teater.',
                'image' => 'images/seed/facility-3.svg',
            ],
            [
                'name' => 'Perpustakaan dan Arsip Seni',
                'description' => 'Koleksi buku seni, katalog pameran, naskah tari, partitur, serta arsip karya dan dokumentasi pertunjukan civitas akademika.',
                'image' => 'images/seed/facility-4.svg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->create($facility);
        }

        $news = [
            [
                'title' => 'Pameran Wajah Nusantara Akan Hadir di Galeri Utama',
                'author' => 'Tim Redaksi',
                'image' => 'images/seed/news-1.svg',
                'published_at' => now()->subDays(2),
                'content' => "Institut Seni dan Budaya akan menyelenggarakan pameran bertajuk \"Wajah Nusantara\" di Galeri Utama selama dua minggu. Pameran ini menampilkan lebih dari 60 karya terpilih dari mahasiswa, dosen, dan alumni.\n\nKurator pameran, Ayu Lestari, menyampaikan bahwa tema ini dipilih untuk merayakan keberagaman budaya sebagai sumber gagasan yang tak pernah habis. Karya-karya yang dipamerkan mencakup lukisan, patung, fotografi, kriya, hingga instalasi digital.\n\nSelain pameran, akan digelar pula lokakarya, tur kuratorial, dan pertunjukan musik tradisi. Masyarakat umum dapat berkunjung tanpa biaya tiket.",
            ],
            [
                'title' => 'Mahasiswa Seni Tari Raih Juara Festival Nasional',
                'author' => 'Humas Kampus',
                'image' => 'images/seed/news-2.svg',
                'published_at' => now()->subDays(6),
                'content' => "Kabar membanggakan datang dari Program Studi Seni Tari. Tim mahasiswa Institut Seni dan Budaya berhasil meraih juara pertama pada Festival Tari Nasional yang digelar di Yogyakarta.\n\nKarya berjudul \"Langkah di Panggung\" memukau dewan juri melalui perpaduan gerak tradisi dan komposisi kontemporer yang kuat. Penampilan tersebut juga mengangkat kisah para penari tradisi yang menjaga warisannya di tengah perubahan zaman.\n\nRektor mengapresiasi kerja keras tim dan berharap prestasi ini menjadi pemicu semangat berkarya bagi mahasiswa lainnya.",
            ],
            [
                'title' => 'Kolaborasi Kampus dengan Komunitas Kriya Lokal',
                'author' => 'Tim Redaksi',
                'image' => 'images/seed/news-3.svg',
                'published_at' => now()->subDays(12),
                'content' => "Institut Seni dan Budaya menandatangani kerja sama dengan sejumlah komunitas kriya lokal untuk pengembangan riset bahan alami dan pemberdayaan perajin.\n\nMelalui program ini, mahasiswa akan terlibat dalam pendampingan desain produk, dokumentasi teknik tradisional, dan penyelenggaraan pameran bersama. Program dijadwalkan berjalan selama satu tahun dengan evaluasi berkala.\n\nKerja sama ini menjadi wujud nyata komitmen kampus dalam menghubungkan dunia akademik dengan kebutuhan masyarakat.",
            ],
            [
                'title' => 'Lokakarya Fotografi Dokumenter untuk Mahasiswa dan Umum',
                'author' => 'Nadia Kusuma',
                'image' => 'images/seed/news-4.svg',
                'published_at' => now()->subDays(18),
                'content' => "Unit Kegiatan Fotografi kampus membuka pendaftaran lokakarya fotografi dokumenter yang akan dilaksanakan selama tiga hari. Peserta akan mempelajari etika dokumentasi, penentuan sudut pandang, hingga produksi esai foto.\n\nLokakarya ini terbuka bagi mahasiswa serta masyarakat umum dengan kuota terbatas. Hasil karya peserta akan dipamerkan dalam mini-exhibition di Galeri Utama.\n\nPendaftaran dapat dilakukan melalui kontak resmi kampus.",
            ],
            [
                'title' => 'Wisuda dan Pameran Karya Tugas Akhir Semester Gasal',
                'author' => 'Humas Kampus',
                'image' => 'images/seed/news-1.svg',
                'published_at' => now()->subDays(25),
                'content' => "Institut Seni dan Budaya menyelenggarakan wisuda dan pembukaan pameran tugas akhir semester gasal. Sebanyak 180 lulusan dari empat program studi turut serta dalam pameran yang berlangsung hingga akhir pekan.\n\nPameran menampilkan karya lukis, patung, film pendek, tari, komposisi musik, hingga proyek desain yang melibatkan mitra komunitas.\n\nKampus mengucapkan selamat kepada seluruh lulusan dan berharap karya mereka terus hidup dan memberi manfaat.",
            ],
            [
                'title' => 'Draf: Rencana Kerja Sama dengan Galeri Internasional',
                'author' => 'Tim Redaksi',
                'image' => 'images/seed/news-2.svg',
                'published_at' => null,
                'status' => 'draft',
                'content' => "Kampus tengah menjajaki peluang kerja sama dengan galeri internasional di kawasan Asia Tenggara untuk program residensi seniman muda. Detail rencana akan diumumkan setelah penandatanganan nota kesepahaman.",
            ],
        ];

        foreach ($news as $item) {
            News::query()->create([
                'title' => $item['title'],
                'content' => $item['content'],
                'author' => $item['author'],
                'image' => $item['image'],
                'status' => $item['status'] ?? 'published',
                'published_at' => $item['published_at'],
            ]);
        }

        $announcements = [
            [
                'title' => 'Pendaftaran Ujian Tengah Semester Dibuka',
                'published_at' => now()->subDays(1),
                'content' => "Mahasiswa diimbau untuk mengisi formulir pendaftaran UTS melalui portal akademik paling lambat 5 hari sebelum pelaksanaan. Pastikan tidak ada tunggakan administrasi.",
            ],
            [
                'title' => 'Jadwal Pengambilan KTM Semester Baru',
                'published_at' => now()->subDays(4),
                'content' => "Pengambilan Kartu Tanda Mahasiswa dapat dilakukan di ruang layanan akademik pada hari kerja pukul 08.00–15.00 WIB. Mahasiswa baru wajib membawa bukti registrasi.",
            ],
            [
                'title' => 'Libur Kampus dalam Rangka Hari Raya',
                'published_at' => now()->subDays(9),
                'content' => "Seluruh kegiatan perkuliahan dan administrasi diliburkan selama tiga hari. Perkuliahan kembali berjalan normal pada hari berikutnya sesuai jadwal masing-masing dosen.",
            ],
            [
                'title' => 'Pembukaan Pendaftaran Beasiswa Prestasi',
                'published_at' => now()->subDays(15),
                'content' => "Beasiswa prestasi non-akademik dan akademik dibuka bagi mahasiswa aktif semester 2 hingga 6. Berkas pendaftaran dikirim melalui email resmi bagian kemahasiswaan.",
            ],
            [
                'title' => 'Perubahan Ruang Kuliah Seni Rupa',
                'published_at' => now()->subDays(22),
                'content' => "Sehubungan dengan renovasi Studio Seni Rupa, perkuliahan Teori Warna dipindahkan sementara ke Ruang Seminar Gedung B lantai 2.",
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->create([
                'title' => $item['title'],
                'content' => $item['content'],
                'status' => 'published',
                'published_at' => $item['published_at'],
            ]);
        }

        $artworks = [
            ['title' => 'Rindu yang Tersisa di Kanvas', 'creator' => 'Ayu Lestari', 'category' => 'Seni Lukis', 'year' => 2025, 'image' => 'images/seed/artwork-1.svg', 'description' => 'Lukisan cat minyak di atas kanvas berukuran 120 x 150 cm yang merekam suasana rindu pada ruang-ruang rumah lama. Sapuan warna bumi dan aksen merah marun menghadirkan kehangatan sekaligus kesunyian.'],
            ['title' => 'Gestur Nusantara', 'creator' => 'Raka Pradipta', 'category' => 'Seni Patung', 'year' => 2024, 'image' => 'images/seed/artwork-2.svg', 'description' => 'Karya patung berbahan kayu mahoni dan kuningan yang mengabstraksi gestur tubuh penari tradisi. Bentuk-bentuk lengkung dan ruang kosong mengajak penonton membaca gerak sebagai bahasa.'],
            ['title' => 'Cahaya Pasar Tradisional', 'creator' => 'Nadia Kusuma', 'category' => 'Fotografi', 'year' => 2025, 'image' => 'images/seed/artwork-3.svg', 'description' => 'Seri fotografi dokumenter yang merekam ritme pasar tradisional pada pagi hari. Fokus pada jatuhan cahaya, interaksi pedagang, dan warna-warna hangat yang hidup.'],
            ['title' => 'Irama Batik Kontemporer', 'creator' => 'Bima Mahendra', 'category' => 'Seni Grafis', 'year' => 2023, 'image' => 'images/seed/artwork-4.svg', 'description' => 'Eksplorasi motif batik melalui teknik cetak tinggi dan lapisan warna bertumpuk. Motif tradisional dipertemukan dengan ritme geometris modern.'],
            ['title' => 'Rumah Anyaman', 'creator' => 'Sari Wulandari', 'category' => 'Seni Kriya', 'year' => 2024, 'image' => 'images/seed/artwork-5.svg', 'description' => 'Instalasi kriya berbahan bambu dan rotan yang membentuk ruang teduh. Karya ini mengangkat pengetahuan lokal tentang anyaman sebagai arsitektur kehidupan.'],
            ['title' => 'Sintesis Cahaya', 'creator' => 'Dimas Anggara', 'category' => 'Seni Digital', 'year' => 2025, 'image' => 'images/seed/artwork-6.svg', 'description' => 'Karya seni digital generatif yang memadukan partikel cahaya dan warna gradasi. Setiap bingkai merupakan hasil improvisasi algoritma yang merespons gerak penonton.'],
            ['title' => 'Langkah di Panggung', 'creator' => 'Kirana Putri', 'category' => 'Seni Tari', 'year' => 2024, 'image' => 'images/seed/artwork-7.svg', 'description' => 'Dokumentasi pertunjukan tari kontemporer yang mengeksplorasi hubungan tubuh, ruang, dan ingatan. Karya ini merupakan bagian dari riset koreografi tugas akhir.'],
            ['title' => 'Gema Angklung', 'creator' => 'Fajar Ramadhan', 'category' => 'Seni Musik', 'year' => 2025, 'image' => 'images/seed/artwork-8.svg', 'description' => 'Komposisi musik eksperimental yang menggabungkan angklung, sintesis elektronik, dan rekaman lapangan. Menghadirkan dialog antara tradisi dan teknologi bunyi.'],
            ['title' => 'Senja di Pelabuhan', 'creator' => 'Ayu Lestari', 'category' => 'Seni Lukis', 'year' => 2023, 'image' => 'images/seed/artwork-1.svg', 'description' => 'Lukisan lanskap pelabuhan saat senja dengan palet oranye, cokelat, dan biru kelam. Menangkap momen perpisahan dan harapan dalam satu sapuan warna.'],
            ['title' => 'Topeng Ekspresi', 'creator' => 'Raka Pradipta', 'category' => 'Seni Patung', 'year' => 2025, 'image' => 'images/seed/artwork-2.svg', 'description' => 'Seri topeng eksperimental dari tanah liat bakar dan serat alami. Setiap topeng menggambarkan emosi yang berbeda sebagai respons terhadap kehidupan sosial hari ini.'],
            ['title' => 'Jejak Tarian', 'creator' => 'Nadia Kusuma', 'category' => 'Fotografi', 'year' => 2024, 'image' => 'images/seed/artwork-3.svg', 'description' => 'Foto gerak lambat yang merekam jejak gerak penari di panggung. Perpaduan pencahayaan rendah dan bayangan menciptakan tekstur visual yang puitis.'],
            ['title' => 'Fragmen Kota', 'creator' => 'Dimas Anggara', 'category' => 'Seni Digital', 'year' => 2026, 'image' => 'images/seed/artwork-6.svg', 'description' => 'Kolase digital yang merangkai ulang potret kota menjadi fragmen-fragmen warna dan garis. Karya masih dalam tahap penyempurnaan kuratorial.', 'status' => 'draft'],
            ['title' => 'Nadi Kayu', 'creator' => 'Sari Wulandari', 'category' => 'Seni Kriya', 'year' => 2026, 'image' => 'images/seed/artwork-5.svg', 'description' => 'Eksperimen ukiran kayu dengan motif denyut nadi. Karya direncanakan dipamerkan pada pameran kriya mendatang.', 'status' => 'draft'],
        ];

        foreach ($artworks as $item) {
            Artwork::query()->create([
                'title' => $item['title'],
                'creator' => $item['creator'],
                'category' => $item['category'],
                'year' => $item['year'],
                'description' => $item['description'],
                'image' => $item['image'],
                'status' => $item['status'] ?? 'published',
            ]);
        }

        $exhibitions = [
            [
                'title' => 'Pameran Akbar: Wajah Nusantara',
                'theme' => 'Keberagaman budaya dalam bahasa visual',
                'description' => "Pameran tahunan Institut Seni dan Budaya yang menampilkan karya terpilih dari mahasiswa, dosen, dan alumni. Mengangkat keberagaman wajah Nusantara melalui lukisan, patung, fotografi, kriya, dan media digital.\n\nPengunjung juga dapat mengikuti tur kuratorial setiap akhir pekan serta lokakarya bersama seniman.",
                'location' => 'Galeri Utama, Gedung A Lantai 1',
                'start_date' => now()->addDays(7)->toDateString(),
                'end_date' => now()->addDays(21)->toDateString(),
                'poster' => 'images/seed/poster-1.svg',
            ],
            [
                'title' => 'Festival Seni Kota',
                'theme' => 'Kota, ingatan, dan ruang publik',
                'description' => "Festival seni yang menghadirkan karya-karya bertema perkotaan dan ruang publik. Melibatkan seniman kampus dan komunitas kota dalam pameran, mural, serta pertunjukan jalanan.",
                'location' => 'Galeri Utama dan Taman Kampus',
                'start_date' => now()->subDays(2)->toDateString(),
                'end_date' => now()->addDays(5)->toDateString(),
                'poster' => 'images/seed/poster-2.svg',
            ],
            [
                'title' => 'Lintas Rupa: Tiga Generasi',
                'theme' => 'Dialog lintas generasi seniman',
                'description' => "Pameran bersama tiga generasi seniman: perintis, pengajar, dan mahasiswa. Menghadirkan perbincangan visual tentang bagaimana tradisi bertemu dengan eksperimentasi baru.",
                'location' => 'Ruang Pamer Temporer, Gedung B',
                'start_date' => now()->addDays(30)->toDateString(),
                'end_date' => now()->addDays(45)->toDateString(),
                'poster' => 'images/seed/poster-3.svg',
            ],
            [
                'title' => 'Panggung Cahaya',
                'theme' => 'Pertunjukan cahaya, tari, dan media',
                'description' => "Pertunjukan multidisiplin yang memadukan tari kontemporer, proyeksi media, dan tata cahaya artistik. Karya kolaboratif dosen dan mahasiswa Seni Tari serta Desain Komunikasi Visual.",
                'location' => 'Teater Kampus',
                'start_date' => now()->subDays(20)->toDateString(),
                'end_date' => now()->subDays(5)->toDateString(),
                'poster' => 'images/seed/poster-4.svg',
            ],
            [
                'title' => 'Titian Kriya 2025',
                'theme' => 'Kriya sebagai bahasa hidup',
                'description' => "Pameran kriya yang menyoroti pengolahan bahan alami seperti bambu, kayu, rotan, dan tanah liat. Menampilkan karya serta proses produksi para perajin muda binaan kampus.",
                'location' => 'Galeri Kriya, Gedung C',
                'start_date' => now()->subDays(55)->toDateString(),
                'end_date' => now()->subDays(35)->toDateString(),
                'poster' => 'images/seed/poster-5.svg',
            ],
            [
                'title' => 'Suara Bawah Tanah',
                'theme' => 'Musik eksperimental dan bunyi lingkungan',
                'description' => "Konser dan instalasi bunyi yang mengolah suara-suara lingkungan kampus menjadi komposisi eksperimental. Melibatkan mahasiswa Seni Musik dan komunitas musik independen.",
                'location' => 'Studio Rekaman dan Ruang Bawah Tanah Gedung B',
                'start_date' => now()->addDays(14)->toDateString(),
                'end_date' => now()->addDays(16)->toDateString(),
                'poster' => 'images/seed/poster-6.svg',
            ],
            [
                'title' => 'Rencana Pameran Musim Panas 2026',
                'theme' => 'Seni dan ekologi',
                'description' => "Draf rencana pameran yang mengangkat isu ekologi dan praktik seni berkelanjutan. Kurator dan rangkaian karya masih dalam proses penjajakan.",
                'location' => 'Galeri Utama',
                'start_date' => now()->addDays(60)->toDateString(),
                'end_date' => now()->addDays(75)->toDateString(),
                'poster' => 'images/seed/poster-1.svg',
                'status' => 'draft',
            ],
        ];

        foreach ($exhibitions as $item) {
            Exhibition::query()->create([
                'title' => $item['title'],
                'theme' => $item['theme'],
                'description' => $item['description'],
                'location' => $item['location'],
                'start_date' => $item['start_date'],
                'end_date' => $item['end_date'],
                'poster' => $item['poster'],
                'status' => $item['status'] ?? 'published',
            ]);
        }
    }
}
