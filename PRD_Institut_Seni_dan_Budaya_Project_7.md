# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# Portal Institut Seni dan Budaya
## Modul Galeri Karya dan Agenda Pameran

**Nomor Absen:** 7  
**Nomor Project:** 7  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** WEB  
**Semester:** III  
**Dosen Pengampu:** Arifin Noor Asyikin  
**Versi:** 1.0

## 1. Pendahuluan

### 1.1 Latar Belakang
Institut Seni dan Budaya membutuhkan portal website resmi sebagai media informasi mengenai profil, program studi, berita, pengumuman, fasilitas, serta kegiatan akademik dan nonakademik. Portal ini memiliki dua modul khusus, yaitu **Galeri Karya (Artworks)** dan **Agenda Pameran (Exhibitions)**, sebagai media dokumentasi dan publikasi karya serta kegiatan seni dan budaya.

### 1.2 Tujuan
1. Menyediakan portal informasi resmi institusi.
2. Menampilkan profil, visi, misi, program studi, dan fasilitas.
3. Menyediakan berita dan pengumuman.
4. Mempublikasikan karya seni mahasiswa dan dosen.
5. Menyediakan informasi agenda pameran.
6. Memudahkan admin dan editor mengelola konten sesuai hak akses.
7. Menyediakan website responsif.

### 1.3 Target Pengguna
- Masyarakat umum dan calon mahasiswa sebagai pengunjung informasi.
- Mahasiswa dan dosen sebagai pembuat/pengguna informasi karya dan pameran.
- Admin sebagai pengelola seluruh sistem.
- Editor sebagai pengelola konten sesuai izin.

## 2. Ruang Lingkup

### 2.1 Halaman Publik
Beranda, profil institusi, sambutan pimpinan, visi-misi, program studi, berita, pengumuman, fasilitas, galeri karya, agenda pameran, detail karya, detail pameran, kontak, dan footer.

### 2.2 Halaman Admin
Login/logout, dashboard, pengelolaan profil, berita, pengumuman, program studi, fasilitas, galeri karya, agenda pameran, manajemen pengguna, dan pengaturan akun.

## 3. Kebutuhan Fungsional

- **Beranda:** hero, identitas institusi, sambutan, visi-misi, berita terbaru, pengumuman, karya unggulan, agenda terdekat, kontak.
- **Profil:** sejarah, deskripsi, visi, misi, sambutan, dan kontak; dapat dikelola admin.
- **Program studi:** daftar, deskripsi, gambar, dan detail; CRUD admin.
- **Berita:** daftar, gambar, judul, tanggal, isi, detail, pencarian, pagination.
- **Pengumuman:** daftar, judul, isi, tanggal, status publikasi.
- **Fasilitas:** daftar fasilitas, foto, nama, dan deskripsi.

## 4. Modul Khusus Project 7

### 4.1 Galeri Karya Seni (`artworks`)
Modul ini menampilkan karya mahasiswa, dosen, dan civitas akademika.

**Fitur publik:**
- Daftar karya dan gambar.
- Judul, pembuat, kategori, tahun, dan deskripsi.
- Halaman detail karya.
- Pencarian, filter kategori, dan pagination.
- Hanya menampilkan karya berstatus `published`.

**Fitur admin/editor berwenang:**
- Tambah, lihat, ubah, dan hapus karya.
- Unggah gambar.
- Kelola judul, pembuat, kategori, tahun, deskripsi, dan status.

**Data utama:** `title`, `slug`, `creator`, `category`, `year`, `description`, `image`, `status`, `created_at`, `updated_at`.

Contoh kategori: Seni Lukis, Seni Patung, Fotografi, Seni Grafis, Seni Kriya, Seni Digital, Seni Tari, dan Seni Musik.

### 4.2 Agenda Pameran (`exhibitions`)
Modul ini menyediakan informasi kegiatan pameran seni dan budaya.

**Fitur publik:**
- Daftar agenda dan poster.
- Nama, tema, tanggal mulai/selesai, lokasi, dan deskripsi.
- Detail agenda.
- Pencarian, filter status, dan pagination.
- Hanya menampilkan agenda yang dipublikasikan.

**Fitur admin/editor berwenang:**
- Tambah, lihat, ubah, dan hapus agenda.
- Unggah poster.
- Kelola tema, deskripsi, lokasi, tanggal, dan status.

**Data utama:** `title`, `slug`, `theme`, `description`, `location`, `start_date`, `end_date`, `poster`, `status`, `created_at`, `updated_at`.

Status waktu agenda ditampilkan sebagai Upcoming, Ongoing, atau Completed berdasarkan tanggal. Status publikasi draft/published merupakan kontrol terpisah.

## 5. Hak Akses

### Admin
Memiliki akses penuh untuk mengelola profil, berita, pengumuman, program studi, fasilitas, artworks, exhibitions, dan pengguna termasuk pengaturan role.

### Editor
Dapat mengelola konten yang diizinkan, seperti berita, pengumuman, galeri karya, dan agenda pameran. Editor tidak dapat mengakses manajemen pengguna, mengubah role, atau mengubah pengaturan khusus admin. Akses terlarang wajib menghasilkan HTTP 403.

## 6. Kebutuhan Nonfungsional

- **Performa:** pagination, optimasi gambar, query efisien.
- **Keamanan:** autentikasi Laravel, password hashing, middleware/policy, validasi server-side, CSRF protection, dan rahasia aplikasi tidak diunggah ke GitHub.
- **Responsivitas:** mendukung lebar 360 px dan 1366 px.
- **Teknologi:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL lokal, PostgreSQL Supabase, Supabase Storage, Vercel, Git/GitHub.

## 7. Struktur Database

Minimal empat tabel utama selain `users`. Rancangan tabel:

| Tabel | Kolom utama | Kegunaan |
|---|---|---|
| `users` | id, name, email, password, role, timestamps | Autentikasi dan role |
| `site_profiles` | id, institution_name, history, description, vision, mission, welcome_message, logo, contact_email, contact_phone, address, timestamps | Profil institusi |
| `news` | id, title, slug, content, image, author, status, published_at, timestamps | Berita |
| `announcements` | id, title, slug, content, status, published_at, timestamps | Pengumuman |
| `study_programs` | id, name, slug, description, image, timestamps | Program studi |
| `facilities` | id, name, slug, description, image, timestamps | Fasilitas |
| `artworks` | id, title, slug, creator, category, year, description, image, status, timestamps | Galeri karya |
| `exhibitions` | id, title, slug, theme, description, location, start_date, end_date, poster, status, timestamps | Agenda pameran |

Setiap tabel memiliki primary key. Slug konten publik harus unik. Kolom gambar menyimpan path/lokasi file; file disimpan pada storage. Relasi pembuat konten dapat ditambahkan sesuai kebutuhan implementasi.

## 8. Alur Sistem

### Pengunjung
1. Membuka website.
2. Melihat beranda dan informasi institusi.
3. Membuka galeri dan memilih karya untuk melihat detail.
4. Membuka agenda pameran dan memilih agenda untuk melihat detail.

### Admin
1. Login dan masuk dashboard.
2. Memilih modul.
3. Melakukan tambah, lihat, ubah, atau hapus data.
4. Sistem memvalidasi dan menyimpan data.
5. Konten published ditampilkan di halaman publik.
6. Admin dapat mengelola pengguna.

### Editor
1. Login dan masuk dashboard.
2. Mengelola konten sesuai izin.
3. Tidak dapat mengakses manajemen pengguna.
4. Akses ke endpoint terlarang menghasilkan HTTP 403.

## 9. Validasi

### Galeri
- Judul, pembuat, kategori, dan deskripsi divalidasi.
- Slug unik.
- Tahun berupa angka valid.
- Gambar harus sesuai tipe dan batas ukuran.
- Status hanya menerima nilai yang diizinkan.

### Agenda
- Nama, tema, lokasi, tanggal mulai, dan tanggal selesai divalidasi.
- Slug unik.
- Tanggal selesai tidak boleh lebih awal dari tanggal mulai.
- Poster harus sesuai tipe dan batas ukuran.
- Status hanya menerima nilai yang diizinkan.

### Login
Email dan password wajib diisi, kredensial diverifikasi, dan semua rute terlindungi memeriksa status login serta role.

## 10. UI/UX

Konsep visual modern, elegan, artistik, dan profesional. Palet yang disarankan: burgundy/merah marun, putih, hitam, dan beige/krem.

Halaman publik mencakup navbar, hero, profil, visi-misi, program studi, berita, pengumuman, galeri grid dengan filter, agenda pameran, dan footer. Dashboard mencakup sidebar, ringkasan data, tabel dengan pagination, form, dan aksi pengelolaan.

## 11. Acceptance Criteria

1. Halaman publik dapat diakses tanpa login.
2. Beranda menampilkan informasi institusi.
3. Profil, visi-misi, dan sambutan tampil.
4. Berita dan pengumuman tampil.
5. Program studi dan fasilitas tampil.
6. Galeri menampilkan karya published.
7. Pengunjung dapat melihat detail, mencari, dan memfilter karya.
8. Agenda menampilkan detail kegiatan.
9. Admin dapat CRUD seluruh modul.
10. Editor hanya dapat mengelola konten sesuai izin.
11. Editor mendapat HTTP 403 pada manajemen pengguna.
12. Terdapat minimal empat tabel utama selain users.
13. Slug konten publik unik.
14. Validasi server-side dan pagination berjalan.
15. Terdapat minimal lima feature test.
16. Tampilan responsif pada 360 px dan 1366 px.
17. Database online menggunakan PostgreSQL Supabase.
18. Unggahan gambar menggunakan Supabase Storage.
19. Website berhasil di-deploy ke Vercel dan diuji secara online.

## 12. Pengujian

Minimal lima Laravel Feature Test:

| No. | Skenario | Hasil |
|---|---|---|
| 1 | Halaman beranda diakses | HTTP 200 |
| 2 | Halaman galeri menampilkan karya published | HTTP 200 dan data sesuai |
| 3 | Admin menambahkan karya | Data tersimpan |
| 4 | Admin membuat agenda pameran | Data tersimpan |
| 5 | Editor mengakses manajemen pengguna | HTTP 403 |

Pengujian tambahan: login valid/tidak valid, validasi form karya, validasi tanggal pameran, slug duplikat, dan pembatasan konten draft.

## 13. Batasan Proyek

- Fokus pada portal informasi Institut Seni dan Budaya.
- Memiliki role admin dan editor.
- Pengunjung hanya melihat konten publik.
- Galeri untuk publikasi karya seni.
- Agenda untuk informasi pameran.
- Tidak mencakup jual beli karya, pembayaran tiket, atau penerimaan mahasiswa.
- Pengelolaan konten melalui dashboard sesuai hak akses.

## 14. Rencana Pengembangan

1. **Perencanaan:** PRD, AGENTS.md, prompt desain.
2. **Desain:** Google Stitch, desain halaman publik dan dashboard, minimal dua revisi, ekspor desain.
3. **Persiapan:** instalasi OpenCode, Laravel 13, Git, dan struktur folder.
4. **Frontend:** Blade, Tailwind CSS, Alpine.js, halaman publik, galeri, agenda.
5. **Backend:** migration, model, controller, autentikasi, role, CRUD, validasi, dan testing.
6. **Database/Storage:** MySQL lokal, Supabase PostgreSQL, dan Supabase Storage.
7. **Deployment:** GitHub, konfigurasi environment, Vercel, dan pengujian online.

## 15. Kesimpulan

Portal Institut Seni dan Budaya menjadi media informasi institusi serta publikasi karya seni dan kegiatan pameran. Pembeda utama Project Nomor 7 adalah modul Galeri Karya Seni (`artworks`) dan Agenda Pameran (`exhibitions`). PRD ini menjadi acuan desain, pengembangan frontend/backend, pengujian, dan deployment sesuai ketentuan UAS Praktik WEB.
