<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\AlumniController;
use App\Http\Controllers\Frontend\TestimonialController;
use App\Http\Controllers\Frontend\AgendaController;
use App\Http\Controllers\Frontend\DownloadController;
use App\Http\Controllers\Frontend\PpdbController;
use App\Http\Controllers\Frontend\TeacherController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsAdminController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Admin\BannerAdminController;
use App\Http\Controllers\Admin\AgendaAdminController;
use App\Http\Controllers\Admin\TeacherAdminController;
use App\Http\Controllers\Admin\AchievementAdminController;
use App\Http\Controllers\Admin\DownloadAdminController;
use App\Http\Controllers\Admin\TestimonialAdminController;
use App\Http\Controllers\Admin\AlumniAdminController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\Admin\SettingAdminController;
use App\Http\Controllers\Admin\PpdbAdminController;
use App\Http\Controllers\Admin\PollingAdminController;
use App\Http\Controllers\Admin\VideoAdminController;

// ===========================
// FRONTEND ROUTES
// ===========================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil pages
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
// Route::get('/profil', [PageController::class, 'show'])->defaults('slug', 'profil')->name('profil');
// Route::get('/sejarah-berdiri', [PageController::class, 'show'])->defaults('slug', 'sejarah-berdiri')->name('sejarah');
// Route::get('/visi-dan-misi', [PageController::class, 'show'])->defaults('slug', 'visi-dan-misi')->name('visi-misi');
// Route::get('/jam-operasional', [PageController::class, 'show'])->defaults('slug', 'jam-operasional')->name('jam-operasional');
Route::get('/prestasi', [PageController::class, 'prestasi'])->name('prestasi');
// Route::get('/fasilitas', [PageController::class, 'show'])->defaults('slug', 'fasilitas')->name('fasilitas');
// Route::get('/ekstra-kurikuler', [PageController::class, 'show'])->defaults('slug', 'ekstra-kurikuler')->name('ekstra-kurikuler');
Route::get('/tenaga-pengajar', [TeacherController::class, 'index'])->name('tenaga-pengajar');

// Informasi
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');
Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda/{slug}', [AgendaController::class, 'show'])->name('agenda.show');
Route::get('/download', [DownloadController::class, 'index'])->name('download.index');
Route::get('/download/{id}', [DownloadController::class, 'download'])->name('download.file');
Route::get('/galeri-foto', [GalleryController::class, 'index'])->name('galeri-foto');
Route::get('/galeri-video', [GalleryController::class, 'video'])->name('galeri-video');

// Other pages
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni');
Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');
Route::get('/spmb', [PpdbController::class, 'index'])->name('ppdb');
Route::post('/spmb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/sitemap', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/polling', [HomeController::class, 'polling'])->name('polling');
Route::post('/polling/vote', [HomeController::class, 'pollingVote'])->name('polling.vote');

// ===========================
// ADMIN AUTH ROUTES
// ===========================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Berita
        Route::resource('berita', NewsAdminController::class);

        // Halaman
        Route::resource('halaman', PageAdminController::class);

        // Galeri Foto
        Route::resource('galeri', GalleryAdminController::class);

        // Galeri Video
        Route::resource('video', VideoAdminController::class);

        // Banner/Slider
        Route::resource('banner', BannerAdminController::class);

        // Agenda
        Route::resource('agenda', AgendaAdminController::class);

        // Tenaga Pengajar
        Route::resource('guru', TeacherAdminController::class);

        // Prestasi
        Route::resource('prestasi', AchievementAdminController::class);

        // Download
        Route::resource('download', DownloadAdminController::class);

        // Testimonial
        Route::resource('testimonial', TestimonialAdminController::class);

        // Alumni
        Route::resource('alumni', AlumniAdminController::class);

        // Pesan Kontak
        Route::get('pesan', [ContactAdminController::class, 'index'])->name('pesan.index');
        Route::get('pesan/{id}', [ContactAdminController::class, 'show'])->name('pesan.show');
        Route::delete('pesan/{id}', [ContactAdminController::class, 'destroy'])->name('pesan.destroy');

        // PPDB
        Route::resource('ppdb', PpdbAdminController::class)->only(['index', 'show', 'destroy']);
        Route::patch('ppdb/{id}/status', [PpdbAdminController::class, 'updateStatus'])->name('ppdb.status');

        // Polling
        Route::resource('polling', PollingAdminController::class);

        // Pengaturan
        Route::get('pengaturan', [SettingAdminController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan', [SettingAdminController::class, 'update'])->name('pengaturan.update');
    });
});
