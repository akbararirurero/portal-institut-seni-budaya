<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ArtworkController as AdminArtworkController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExhibitionController as AdminExhibitionController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{studyProgram:slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/galeri', [ArtworkController::class, 'index'])->name('artworks.index');
Route::get('/galeri/{artwork:slug}', [ArtworkController::class, 'show'])->name('artworks.show');
Route::get('/agenda', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/agenda/{exhibition:slug}', [ExhibitionController::class, 'show'])->name('exhibitions.show');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard (Admin & Editor)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('akun', [AccountController::class, 'update'])->name('account.update');

    Route::resource('berita', AdminNewsController::class)
        ->parameters(['berita' => 'news'])
        ->names('news')
        ->except(['show']);

    Route::resource('pengumuman', AdminAnnouncementController::class)
        ->parameters(['pengumuman' => 'announcement'])
        ->names('announcements')
        ->except(['show']);

    Route::resource('galeri', AdminArtworkController::class)
        ->parameters(['galeri' => 'artwork'])
        ->names('artworks');

    Route::resource('agenda', AdminExhibitionController::class)
        ->parameters(['agenda' => 'exhibition'])
        ->names('exhibitions');
});

/*
|--------------------------------------------------------------------------
| Khusus Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [AdminProfileController::class, 'update'])->name('profile.update');

    Route::resource('program-studi', AdminStudyProgramController::class)
        ->parameters(['program-studi' => 'studyProgram'])
        ->names('study-programs')
        ->except(['show']);

    Route::resource('fasilitas', AdminFacilityController::class)
        ->parameters(['fasilitas' => 'facility'])
        ->names('facilities')
        ->except(['show']);

    Route::resource('pengguna', UserController::class)
        ->parameters(['pengguna' => 'user'])
        ->names('users')
        ->except(['show']);
});
