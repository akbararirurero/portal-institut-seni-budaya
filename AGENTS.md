# AGENTS.md — Portal Institut Seni dan Budaya

Panduan singkat untuk developer/AI agent yang melanjutkan proyek ini. Sumber kebenaran kebutuhan ada di `PRD_Institut_Seni_dan_Budaya_Project_7.md` dan dokumentasi lengkap di `README.md`.

## Ringkasan Proyek

- Laravel 13 + Blade + Tailwind CSS 4 + Alpine.js, database lokal MySQL (`institut_seni_budaya`), produksi Supabase PostgreSQL + Supabase Storage, deploy Vercel.
- Dua modul khas: **Galeri Karya** (`artworks`) dan **Agenda Pameran** (`exhibitions`).
- Bahasa antarmuka, pesan validasi, dan dokumentasi: **Indonesia**.
- Palet visual: burgundy/marun, putih, hitam, beige/krem; responsif 360 px dan 1366 px.

## Perintah Penting

```powershell
# Build aset WAJIB sebelum test / menjalankan view (manifest Vite)
npm run build

# Database lokal
php artisan migrate:fresh --seed
php artisan storage:link

# Test (SQLite in-memory, Storage::fake)
php artisan test

# Server lokal
php artisan serve
```

## Konvensi & Aturan

- **Rute** terpusat di `routes/web.php`. Alias middleware `role` didaftarkan di `bootstrap/app.php` (`App\Http\Middleware\EnsureUserHasRole`).
- **Hak akses**:
  - `auth` + `role:admin,editor`: dashboard, akun, berita, pengumuman, galeri, agenda.
  - `auth` + `role:admin`: profil institusi, program studi, fasilitas, pengguna.
  - Editor yang mengakses rute admin-only wajib mendapat **403**. Tamu diarahkan ke `/login`.
- **Slug** dibuat otomatis dan unik lewat trait `App\Models\Concerns\HasUniqueSlug`; jangan set slug manual dari form.
- **Konten publik** wajib difilter `published()` dan detail draft harus `abort_unless($model->isPublished(), 404)`.
- **Agenda pameran**: status waktu (`upcoming`, `ongoing`, `completed`) dihitung dari tanggal melalui scope `timeStatus()`; status publikasi (`draft`/`published`) disimpan di kolom `status`.
- **Validasi** selalu di Form Request (`app/Http/Requests/Admin`) dengan pesan Indonesia; `lang/id/validation.php` berisi pesan umum.
- **Upload gambar** hanya melalui `App\Support\Media`:
  - `Media::disk()` mengikuti `UPLOADS_DISK` (`public` lokal / `supabase` S3).
  - Jangan menghapus aset seed `images/seed/...` atau URL `http(s)://`.
  - `Storage::fake('public')` dipakai test; field file di test memakai `UploadedFile::fake()->create('x.jpg', size, 'image/jpeg')`.
- **Tailwind 4**: kelas komponen kustom di `resources/css/app.css` tidak boleh memakai `@apply` ke kelas kustom lain; tulis utilitas dasar secara inline.
- **Layout** publik menerima `$siteProfile` dari `AppServiceProvider` (view composer `layouts.public`).
- **Akun admin** tidak boleh menghapus dirinya sendiri atau menurunkan role admin miliknya sendiri (dijaga di `Admin\UserController`).

## Struktur Kunci

- `app/Models/` — `SiteProfile`, `News`, `Announcement`, `StudyProgram`, `Facility`, `Artwork`, `Exhibition`, `User`, trait `HasUniqueSlug`.
- `app/Support/Media.php` — helper disk/url/store/delete gambar.
- `config/filesystems.php` — disk `public` + `supabase`.
- `database/seeders/DatabaseSeeder.php` — data contoh & akun demo (`admin@institutsenibudaya.test` / `editor@institutsenibudaya.test`, password `password`).
- `resources/views/` — halaman publik, auth, admin, komponen, error 403/404.
- `tests/Feature/` — `PublicPortalTest`, `AuthAndRoleTest`, `ArtworkManagementTest`, `ExhibitionManagementTest`, `ContentManagementTest`.
- `api/index.php` + `vercel.json` + `.vercelignore` — kesiapan deploy Vercel (storage `/tmp`, aset statis, build aset via script composer `vercel`).

## Deployment

- Jangan menganggap deploy Vercel/Supabase sudah dilakukan bila kredensial tidak tersedia; konfigurasi dan langkah ada di `README.md` §8–§11.
- Di Vercel: `UPLOADS_DISK=supabase`, `DB_CONNECTION=pgsql`, isi `DB_URL`/`DB_SSLMODE`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `LOG_CHANNEL=stderr`.
- Jangan pernah commit `.env` atau kredensial asli.
