# Portal Institut Seni dan Budaya

Portal informasi resmi **Institut Seni dan Budaya** beserta dua modul utama, yaitu **Galeri Karya Seni** (`artworks`) dan **Agenda Pameran** (`exhibitions`). Aplikasi dibangun dengan **Laravel 13**, **Blade**, **Tailwind CSS 4**, dan **Alpine.js**, serta disiapkan untuk database lokal MySQL (Laragon) dan produksi **Supabase PostgreSQL + Supabase Storage** dengan deployment **Vercel**.

Proyek ini mengikuti `PRD_Institut_Seni_dan_Budaya_Project_7.md` (Project Nomor 7, mata kuliah WEB).

---

## 1. Fitur Utama

### Halaman Publik (tanpa login)

| Halaman | URL | Fitur |
|---|---|---|
| Beranda | `/` | Hero, profil singkat, visi & misi, statistik, program studi, berita terbaru, pengumuman, karya unggulan, agenda mendatang |
| Profil | `/profil` | Sejarah, visi, misi, sambutan direktur, dan data institusi |
| Program Studi | `/program-studi`, `/program-studi/{slug}` | Daftar dan detail program studi |
| Fasilitas | `/fasilitas` | Daftar fasilitas kampus |
| Berita | `/berita`, `/berita/{slug}` | Daftar berita published, pencarian, pagination, detail berita |
| Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar dan detail pengumuman published |
| Galeri Karya | `/galeri`, `/galeri/{slug}` | Grid karya published, **pencarian** (`?q=`), **filter kategori** (`?category=`), **pagination**, halaman detail + karya terkait |
| Agenda Pameran | `/agenda`, `/agenda/{slug}` | Daftar pameran published, **pencarian** (`?q=`), **filter status waktu** (`?status=upcoming\|ongoing\|completed`), **pagination**, detail pameran + agenda terkait |
| Kontak | `/kontak` | Informasi kontak, alamat, jam layanan, dan peta lokasi |

- Konten berstatus **draft** tidak pernah tampil di halaman publik (daftar maupun detail → HTTP 404).
- Tampilan responsif untuk layar **360 px** (mobile) hingga **1366 px** (desktop) dengan palet burgundy/marun, putih, hitam, dan beige/krem.
- Navigasi mobile, galeri, dan elemen interaktif memakai **Alpine.js**.

### Autentikasi & Hak Akses

- Login/logout dengan verifikasi email dan password (`POST /login`, `POST /logout`).
- Middleware `auth` + alias `role` (`EnsureUserHasRole`) melindungi seluruh rute `/admin`.
- **Admin** memiliki akses penuh; **Editor** hanya dapat mengelola konten dan akun pribadinya.
- Pelanggaran hak akses menghasilkan **HTTP 403** dengan halaman error kustom.

| Modul Dashboard | URL | Admin | Editor |
|---|---|:---:|:---:|
| Dashboard & statistik | `/admin` | ✅ | ✅ |
| Pengaturan akun sendiri | `/admin/akun` | ✅ | ✅ |
| Berita (CRUD) | `/admin/berita` | ✅ | ✅ |
| Pengumuman (CRUD) | `/admin/pengumuman` | ✅ | ✅ |
| Galeri Karya (CRUD + upload gambar) | `/admin/galeri` | ✅ | ✅ |
| Agenda Pameran (CRUD + upload poster) | `/admin/agenda` | ✅ | ✅ |
| Profil Institusi | `/admin/profil` | ✅ | ⛔ 403 |
| Program Studi (CRUD) | `/admin/program-studi` | ✅ | ⛔ 403 |
| Fasilitas (CRUD) | `/admin/fasilitas` | ✅ | ⛔ 403 |
| Manajemen Pengguna (CRUD + role) | `/admin/pengguna` | ✅ | ⛔ 403 |

### Aturan Bisnis Penting

- **Slug unik otomatis** untuk berita, pengumuman, karya seni, agenda pameran, program studi, dan fasilitas melalui trait `App\Models\Concerns\HasUniqueSlug` (judul sama → suffix `-2`, `-3`, dst.) serta unique index di database.
- **Status karya & agenda**: `draft` / `published`. Agenda memiliki tambahan **status waktu otomatis** (`Upcoming`, `Ongoing`, `Completed`) yang dihitung dari `start_date` dan `end_date` melalui `Exhibition::timeStatus()`, `timeStatusKey()`, dan scope `timeStatus()`.
- **Validasi server-side** pada seluruh form (Form Request) dengan pesan berbahasa Indonesia (`lang/id/validation.php`), termasuk validasi tanggal selesai tidak boleh sebelum tanggal mulai, batas ukuran/tipe gambar, dan nilai status yang diizinkan.
- **Admin tidak dapat menghapus akun sendiri** dan tidak dapat menurunkan role admin miliknya sendiri.
- **Pagination** pada seluruh daftar publik dan tabel dashboard.
- Upload gambar memakai `App\Support\Media` (`Media::disk()`, `Media::url()`, `Media::store()`, `Media::delete()`) sehingga penyimpanan lokal (`public`) dan Supabase Storage (`supabase`) dapat diganti hanya lewat environment variable `UPLOADS_DISK`.

---

## 2. Teknologi

- **Backend:** PHP 8.3+ (diuji pada PHP 8.4.25), Laravel 13, Eloquent ORM, Form Request, Middleware role
- **Frontend:** Blade, Tailwind CSS 4 (`@tailwindcss/vite`), Alpine.js, Vite 7
- **Database lokal:** MySQL 8 (`institut_seni_budaya`)
- **Database produksi:** PostgreSQL (Supabase) — lihat bagian [Supabase PostgreSQL](#8-konfigurasi-supabase-postgresql)
- **Storage produksi:** Supabase Storage (S3-compatible, `league/flysystem-aws-s3-v3`) — lihat bagian [Supabase Storage](#9-konfigurasi-supabase-storage)
- **Deployment:** Vercel dengan runtime komunitas `vercel-php@0.9.0` — lihat bagian [Deploy ke Vercel](#10-deploy-ke-vercel)
- **Pengujian:** PHPUnit 12 / Laravel Feature Test (39 test, 265 assertion)

---

## 3. Struktur Database

Delapan tabel domain utama (di luar `users`, `sessions`, `cache`, `jobs`) dibuat melalui migration:

| Tabel | Model | Keterangan |
|---|---|---|
| `site_profiles` | `SiteProfile` | Profil institusi (nama, sejarah, visi, misi, sambutan, alamat, kontak, logo, jam layanan) |
| `news` | `News` | Berita (`title`, `slug` unik, `author`, `image`, `content`, `published_at`, `status`) |
| `announcements` | `Announcement` | Pengumuman (`title`, `slug` unik, `image`, `content`, `published_at`, `status`) |
| `study_programs` | `StudyProgram` | Program studi (`name`, `slug` unik, `degree`, `description`, `duration`, `image`) |
| `facilities` | `Facility` | Fasilitas (`name`, `slug` unik, `description`, `image`) |
| `artworks` | `Artwork` | Karya seni (`title`, `slug` unik, `creator`, `category`, `year`, `description`, `image`, `status`) |
| `exhibitions` | `Exhibition` | Agenda pameran (`title`, `slug` unik, `theme`, `description`, `location`, `start_date`, `end_date`, `poster`, `status`) |
| `users` | `User` | Akun dashboard dengan kolom `role` (`admin` / `editor`) |

Kategori karya seni yang tersedia: Seni Lukis, Seni Patung, Fotografi, Seni Grafis, Seni Kriya, Seni Digital, Seni Tari, Seni Musik.

### Data Seeder

`DatabaseSeeder` membuat data contoh realistis:

- **2 pengguna** (admin dan editor)
- **1 profil institusi**, **4 program studi**, **4 fasilitas**
- **6 berita** (1 draft), **5 pengumuman** (1 draft)
- **13 karya seni** (2 draft), **7 agenda pameran** (1 draft)
- Aset gambar seed statis tersedia di `public/images/seed/` (SVG)

---

## 4. Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/            # Controller publik (Home, Artwork, Exhibition, ...)
│   ├── Controllers/Admin/      # Controller dashboard (Dashboard, CRUD, User, Account)
│   ├── Middleware/             # EnsureUserHasRole (alias "role")
│   └── Requests/Admin/         # Form Request validasi dashboard
├── Models/                     # Model Eloquent + Concerns/HasUniqueSlug
├── Providers/                  # AppServiceProvider (locale id, siteProfile untuk layout)
└── Support/Media.php           # Helper upload/URL/hapus gambar multi-disk
api/index.php                   # Entry point serverless Vercel (storage /tmp + aset statis)
config/filesystems.php          # Disk "public" lokal + disk "supabase" (S3)
database/
├── migrations/                 # users + 7 migration domain
├── factories/                  # Factory semua model untuk test/seeder
└── seeders/DatabaseSeeder.php  # Data contoh
lang/id/validation.php          # Pesan validasi berbahasa Indonesia
public/
├── build/                      # Hasil build Vite (npm run build)
└── images/seed/                # Gambar seed SVG (tidak dihapus oleh Media::delete)
resources/
├── css/app.css                 # Tailwind 4 + tema warna burgundy/beige + komponen
├── js/app.js                   # Inisialisasi Alpine.js
└── views/
    ├── layouts/                # Layout publik & admin
    ├── components/             # Komponen Blade (admin image-input, dll.)
    ├── {home,profile,...}/     # Halaman publik
    ├── admin/                  # Halaman dashboard per modul
    ├── auth/login.blade.php
    └── errors/403.blade.php, 404.blade.php
routes/web.php                  # Seluruh rute publik, auth, dan admin
tests/Feature/                  # 5 file feature test + ExampleTest
vercel.json                     # Konfigurasi deployment Vercel
.vercelignore                   # File yang tidak perlu diunggah ke Vercel
```

---

## 5. Menjalankan di Lokal (Laragon / MySQL)

Prasyarat: **PHP ≥ 8.3** dengan ekstensi umum Laravel, **Composer 2**, **Node.js 22+ / npm**, dan **MySQL** (mis. Laragon).

```powershell
# 1. Install dependensi PHP & JavaScript
composer install
npm install

# 2. Siapkan environment
copy .env.example .env
php artisan key:generate

# 3. Buat database lokal (lewati bila sudah ada)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS institut_seni_budaya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Migrasi + seed data contoh
php artisan migrate:fresh --seed

# 5. Symlink storage lokal untuk gambar unggahan
php artisan storage:link

# 6. Build aset Vite (WAJIB agar @vite tersedia)
npm run build

# 7. Jalankan server
php artisan serve
```

Buka **http://localhost:8000** (sesuai `APP_URL=http://localhost:8000` di `.env`).

> Jika memakai virtual host Laragon di port 80, sesuaikan `APP_URL` pada `.env` dengan alamat virtual host Anda agar URL gambar unggahan lokal benar.
>
> Mode pengembangan hot-reload: jalankan `npm run dev` di terminal terpisah saat `php artisan serve` berjalan, atau gunakan `composer run dev`.

### Akun Demo

| Role | Email | Password | Akses |
|---|---|---|---|
| Admin | `admin@institutsenibudaya.test` | `password` | Seluruh modul |
| Editor | `editor@institutsenibudaya.test` | `password` | Dashboard, akun, berita, pengumuman, galeri, agenda |

Login melalui **http://localhost:8000/login**.

> Kotak informasi akun demo hanya ditampilkan saat `APP_ENV=local` (pengembangan). Di lingkungan produksi (Vercel, `APP_ENV=production`) kotak tersebut otomatis disembunyikan dari halaman login.

---

## 6. Pengujian

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`) dan `Storage::fake('public')`, sehingga tidak mengubah database MySQL lokal.

```powershell
npm run build       # manifest Vite harus ada karena view dirender oleh test
php artisan test
```

Hasil terakhir di lingkungan pengembangan: **39 passed (265 assertions)**.

| No. | Skenario PRD §12 | Test | Hasil |
|---|---|---|---|
| 1 | Halaman beranda diakses | `PublicPortalTest::test_beranda_dapat_diakses_dan_menampilkan_informasi_institusi` | HTTP 200, informasi institusi tampil |
| 2 | Halaman galeri menampilkan karya published | `PublicPortalTest::test_halaman_galeri_hanya_menampilkan_karya_published` | HTTP 200, hanya karya `published` yang tampil |
| 3 | Admin menambahkan karya | `ArtworkManagementTest::test_admin_dapat_menambahkan_karya_seni` | Data tersimpan di database |
| 4 | Admin membuat agenda pameran | `ExhibitionManagementTest::test_admin_dapat_membuat_agenda_pameran` | Data tersimpan di database |
| 5 | Editor mengakses manajemen pengguna | `AuthAndRoleTest::test_editor_mendapat_403_saat_mengakses_manajemen_pengguna` | HTTP 403 |

Pengujian tambahan yang tercakup:

- Login valid/tidak valid, validasi field login, logout, tamu diarahkan ke login, editor tetap dapat mengakses modul konten, admin dapat mengelola pengguna, admin tidak dapat menghapus akun sendiri.
- CRUD berita/pengumuman (dengan `published_at` otomatis), profil institusi, program studi, fasilitas, pengaturan akun (termasuk penolakan password saat ini yang salah).
- CRUD karya seni & agenda pameran oleh admin dan editor, validasi form, validasi tahun & gambar/poster, validasi `end_date >= start_date`, slug otomatis unik untuk judul yang sama, status waktu agenda otomatis (`Upcoming`/`Ongoing`/`Completed`), konten draft → 404, pencarian/filter/pagination galeri dan agenda.

---

## 7. Penyimpanan Gambar (Lokal vs Supabase Storage)

Semua unggahan (gambar karya, poster agenda, gambar berita/pengumuman, foto program studi/fasilitas, logo) melewati `App\Support\Media`:

- **Lokal (default):** `UPLOADS_DISK=public` → file tersimpan di `storage/app/public`, URL diakses lewat symlink `public/storage` (jalankan `php artisan storage:link`).
- **Produksi:** `UPLOADS_DISK=supabase` → file tersimpan di bucket Supabase Storage melalui disk `supabase` (driver `s3`, memakai `league/flysystem-aws-s3-v3`).
- Gambar seed bawaan beralamat `images/seed/...` (ada di `public/images/seed/`) dan tidak pernah dihapus oleh `Media::delete()`.

---

## 8. Konfigurasi Supabase PostgreSQL

Langkah menyiapkan database produksi:

1. Buat project baru di [Supabase](https://supabase.com).
2. Buka **Project Settings → Database** (atau tombol **Connect**), salin connection string **Session pooler** (kompatibel IPv4, port `5432`) atau **Direct connection**.
3. Isi environment variable berikut di `.env` produksi / dashboard Vercel:

```dotenv
DB_CONNECTION=pgsql
DB_URL="postgresql://postgres.<project-ref>:<password>@aws-0-<region>.pooler.supabase.com:5432/postgres?sslmode=require"
DB_SSLMODE=require
```

> Salin host, user, dan port persis dari dashboard Supabase karena format host pooler dapat berbeda per region/project. `config/database.php` sudah membaca `DB_URL` dan `DB_SSLMODE` untuk koneksi `pgsql`; parameter `sslmode=require` juga dipahami oleh `PostgresConnector`.

4. Jalankan migrasi + seeder ke Supabase dari mesin lokal (dengan `.env` production aktif) **satu kali**:

```powershell
php artisan migrate --force
php artisan db:seed --force
```

> Hati-hati: `migrate:fresh` menghapus seluruh tabel. Jangan gunakan pada database yang sudah berisi data.

Seluruh migration proyek hanya memakai fitur portable Laravel Schema Builder + query Eloquent yang kompatibel MySQL dan PostgreSQL, sehingga dapat dijalankan di Supabase tanpa perubahan kode.

---

## 9. Konfigurasi Supabase Storage

1. Di dashboard Supabase, buka **Storage → New bucket**.
2. Buat bucket bernama `seni-budaya` dan aktifkan **Public bucket** (agar URL publik dapat diakses tanpa signed URL).
3. Buka **Project Settings → Storage** (bagian **S3 Connection / S3 Access Keys**) lalu buat Access Key ID dan Secret Access Key.
4. Isi environment variable:

```dotenv
UPLOADS_DISK=supabase
FILESYSTEM_DISK=local

SUPABASE_ACCESS_KEY_ID=<access-key-id>
SUPABASE_SECRET_ACCESS_KEY=<secret-access-key>
SUPABASE_REGION=ap-southeast-1          # sesuaikan region project Supabase Anda
SUPABASE_BUCKET=seni-budaya
SUPABASE_ENDPOINT=https://<project-ref>.storage.supabase.co/storage/v1/s3
SUPABASE_STORAGE_URL=https://<project-ref>.supabase.co/storage/v1/object/public/seni-budaya
SUPABASE_USE_PATH_STYLE_ENDPOINT=true
```

Penjelasan singkat:

- `UPLOADS_DISK=supabase` mengarahkan semua unggahan baru ke bucket Supabase.
- `SUPABASE_ENDPOINT` adalah endpoint S3-compatible (bukan URL REST biasa).
- `SUPABASE_STORAGE_URL` adalah basis URL publik untuk membentuk URL file (`Storage::disk('supabase')->url($path)` → `SUPABASE_STORAGE_URL/<path>`).
- Setelah mengubah `.env` lokal, jalankan `php artisan config:clear` (bila pernah melakukan config cache).
- Pastikan bucket benar-benar **Public**; tanpa itu `Media::url()` akan menghasilkan URL yang tidak dapat dibuka pengunjung.

---

## 10. Deploy ke Vercel

Konfigurasi Vercel sudah disiapkan di repository:

- **`vercel.json`** — konfigurasi deployment:
  - `framework: null` agar Vercel tidak memakai preset Vite yang mencari folder `dist/` (penyebab error `STATIC_BUILD_NO_OUT_DIR`).
  - `buildCommand: "npm run build"` + `outputDirectory: "public"` sehingga aset Vite (`public/build`) dan gambar seed (`public/images`) disajikan sebagai output statis.
  - `functions.api/index.php` memakai runtime `vercel-php@0.9.0` (PHP 8.5), memori 1024 MB, durasi maksimal 30 detik.
  - `routes` mengarahkan `/`, `/index.php`, dan `/.htaccess` ke fungsi **sebelum** handler `filesystem` (mencegah source `public/index.php` tersaji mentah), lalu melayani aset statis lewat `filesystem`, dan fallback semua request lain ke `/api/index.php`.
- **`api/index.php`** — entry point serverless:
  - Menyajikan file statis dari `public/` (`/build/...`, `/images/...`, favicon, dll.) bila diperlukan.
  - Mengarahkan `LARAVEL_STORAGE_PATH`, view terkompilasi, cache config/route/event/service/package ke `/tmp/storage` karena filesystem Vercel read-only (hanya `/tmp` yang writable).
  - Menjalankan Laravel melalui `bootstrap/app.php` dan `Request::capture()`.
- **`bootstrap/app.php`** — `trustProxies(at: '*')` agar URL aset/session mengikuti skema HTTPS di balik proxy Vercel (menghindari mixed content).
- **`composer.json`** — script `vercel` (`npm ci --no-audit --no-fund` lalu `npm run build`) dipanggil otomatis oleh runtime `vercel-php` saat build untuk menghasilkan aset Vite di `public/build`.
- **`.vercelignore`** — mencegah `.env`, `vendor`, `node_modules`, log/cache lokal, dan symlink storage ikut terunggah.
- **`storage:link` tidak dibutuhkan di produksi** karena unggahan disimpan di Supabase Storage dan gambar seed berada di `public/images/seed/`.

### Langkah Deploy

1. **Siapkan GitHub** (lihat bagian [Git & GitHub](#11-git--github)) dan pastikan `.env` tidak ikut ter-commit.
2. Buka [vercel.com/new](https://vercel.com/new), import repository GitHub proyek ini.
3. Pilih framework preset **Other** (biarkan build command kosong; runtime PHP menangani build dependensi lewat `vercel.json`).
4. Tambahkan **Environment Variables** untuk Production (dan Preview bila perlu):

```dotenv
APP_NAME="Institut Seni dan Budaya"
APP_ENV=production
APP_KEY=base64:<hasil php artisan key:generate --show>
APP_DEBUG=false
APP_URL=https://<domain-vercel-anda>.vercel.app
APP_LOCALE=id
APP_FALLBACK_LOCALE=en

DB_CONNECTION=pgsql
DB_URL="postgresql://postgres.<project-ref>:<password>@aws-0-<region>.pooler.supabase.com:5432/postgres?sslmode=require"
DB_SSLMODE=require

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_CHANNEL=stderr

UPLOADS_DISK=supabase
SUPABASE_ACCESS_KEY_ID=<access-key-id>
SUPABASE_SECRET_ACCESS_KEY=<secret-access-key>
SUPABASE_REGION=ap-southeast-1
SUPABASE_BUCKET=seni-budaya
SUPABASE_ENDPOINT=https://<project-ref>.storage.supabase.co/storage/v1/s3
SUPABASE_STORAGE_URL=https://<project-ref>.supabase.co/storage/v1/object/public/seni-budaya
SUPABASE_USE_PATH_STYLE_ENDPOINT=true
```

5. Klik **Deploy**. Runtime akan menjalankan `composer install`, lalu script composer `vercel` (`npm ci` + `npm run build`), lalu mengemas aplikasi + `public/build` ke fungsi.
6. Sebelum atau sesudah deploy pertama, jalankan migrasi + seeder ke Supabase dari lokal dengan kredensial production (langkah pada bagian [Supabase PostgreSQL](#8-konfigurasi-supabase-postgresql)).
7. Verifikasi hasil deploy:
   - Semua halaman publik mengembalikan HTTP 200 dan aset CSS/JS/gambar seed termuat.
   - `/admin` mengarahkan tamu ke `/login`; login admin & editor berhasil.
   - Unggah gambar karya/poster baru → file muncul di bucket Supabase dan tampil di halaman publik.
   - Karya/agenda draft mengembalikan HTTP 404 di URL publik.
   - Editor mendapat HTTP 403 di `/admin/pengguna`, `/admin/profil`, `/admin/program-studi`, `/admin/fasilitas`.

### Catatan Penting Vercel

- `vercel-php` adalah **runtime komunitas** (bukan runtime resmi Vercel). Bila kebijakan kampus/kelas mengharuskan runtime resmi, alternatifnya adalah membungkus aplikasi sebagai container PHP (Docker) di Vercel; struktur proyek ini tetap kompatibel.
- Filesystem fungsi hanya sementara (`/tmp`). Karena itu **jangan gunakan `UPLOADS_DISK=public` di Vercel** — selalu `UPLOADS_DISK=supabase`.
- Session, cache, dan queue memakai database Supabase agar state tidak hilang saat instance serverless berganti.
- Runtime tidak menjalankan migrasi otomatis; jalankan migrasi dari lokal/CLI terhadap `DB_URL` Supabase.
- `APP_KEY` harus diisi di Environment Variables dan tidak boleh berubah antar-deploy (cookie/session terenkripsi bergantung padanya).

---

## 11. Git & GitHub

Repository belum diinisialisasi saat pengembangan awal. `.gitignore` sudah mengecualikan `.env`, `vendor`, `node_modules`, `public/build`, `public/storage`, dan file cache/log.

```powershell
git init -b main
git add .
git commit -m "feat: portal Institut Seni dan Budaya dengan galeri karya dan agenda pameran"
git remote add origin https://github.com/<username>/<repo>.git
git push -u origin main
```

Pastikan file `.env` tidak pernah ikut ter-commit. Untuk Vercel via GitHub, `public/build` tidak perlu di-commit karena dibangun otomatis oleh script `vercel` saat deploy; untuk deploy lewat Vercel CLI dari mesin lokal, jalankan `npm run build` terlebih dahulu.

---

## 12. Status Verifikasi & Batasan

**Sudah diverifikasi secara lokal:**

- `php artisan migrate:fresh --seed --force` pada MySQL 8 `institut_seni_budaya` berhasil (2 pengguna, 6 berita, 5 pengumuman, 13 karya, 7 agenda, 4 program studi, 4 fasilitas, 1 profil).
- `php artisan test` → **39 passed, 265 assertions**.
- `npm run build` → `public/build/manifest.json` + aset CSS/JS berhasil dibuat.
- `php artisan storage:link` dan `php artisan route:list` berjalan.
- Smoke test HTTP lokal: seluruh halaman publik, halaman detail, `/login`, dan seluruh halaman `/admin` mengembalikan 200 setelah login admin; `/admin` tanpa login mengarah ke `/login` (302); URL karya & agenda draft mengembalikan 404.
- `php -l api/index.php`, validasi `vercel.json`, dan `composer validate` lolos.

**Belum dilakukan di lingkungan ini:**

- **Deploy nyata ke Vercel** dan **pengujian daring** — memerlukan akun/kredensial Vercel.
- **Koneksi nyata ke Supabase PostgreSQL & Supabase Storage** — memerlukan project Supabase dan kredensial (connection string, S3 access key). Kode, konfigurasi disk, dan migration sudah disiapkan kompatibel untuk keduanya.
- **Push ke GitHub** — memerlukan repository remote dan autentikasi GitHub.

Batasan produk sesuai PRD §13: tidak mencakup jual beli karya, pembayaran tiket, atau penerimaan mahasiswa. Fokus pada portal informasi, publikasi karya, agenda pameran, dan pengelolaan konten berbasis role admin/editor.

---

## Referensi

- `PRD_Institut_Seni_dan_Budaya_Project_7.md` — spesifikasi kebutuhan proyek.
- `AGENTS.md` — panduan singkat konvensi dan perintah pengembangan.
- [Dokumentasi Laravel 13](https://laravel.com/docs)
- [Dokumentasi Tailwind CSS 4](https://tailwindcss.com/docs)
- [Supabase Docs](https://supabase.com/docs)
