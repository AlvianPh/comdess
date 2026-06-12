<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use Laravel\Sanctum\Http\Controllers\CsrfCookieController;
use App\Http\Controllers\SejarahDesaController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Storage;
use App\Models\GaleriFoto;
use App\Http\Controllers\BeritaAcaraFileController;
use App\Http\Controllers\RkpDesaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\RpjmDesaController;
use App\Http\Controllers\RpjmProgramController;
use App\Http\Controllers\RkpController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\ApbdesController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SambutanController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemografiPendudukController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::resource('artikel', ArtikelController::class);
});
Route::get('/rkp/download/{id}', [RkpDesaController::class, 'download'])->name('rkp.download');
Route::get('/galery', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/profil/visi', [HomeController::class, 'visi'])->name('profil.visi');
Route::get('/profil/sejarah', [HomeController::class, 'sejarah'])->name('profil.sejarah');
Route::get('/profil/struktur', [HomeController::class, 'struktur'])->name('profil.struktur');
Route::get('/profil/geografis', [HomeController::class, 'geografis'])->name('profil.geografis');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/artikel/{slug}', [HomeController::class, 'show'])->name('pages.artikel-detail');
Route::get('/informasi', [HomeController::class, 'informasi'])->name('informasi');
Route::get('/informasi/{id}', [HomeController::class, 'informasiDetail'])->name('informasi.detail');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sanctum/csrf-cookie', [CsrfCookieController::class, 'show'])
     ->name('sanctum.csrf-cookie');

// 2) Routes untuk guest (belum login)
Route::middleware('guest')->group(function () {
    // Tampilkan form login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    // Proses login
    Route::post('/login', [AuthController::class, 'login']);
});

// 3) Routes untuk user yang sudah ter‐auth
Route::middleware('auth:sanctum')->group(function () {
    // Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
    Route::resource('sejarah-desa', SejarahDesaController::class);
    
Route::resource('visi-misi', VisiMisiController::class);
Route::resource('struktur-organisasi', StrukturOrganisasiController::class);
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'update'])->name('kontak.update');
Route::resource('galeri', GaleriController::class);
Route::delete('/galeri-foto/{id}', function ($id) {
    $foto = GaleriFoto::findOrFail($id);
    Storage::disk('public')->delete($foto->path); // hapus file fisik
    $foto->delete(); // hapus record dari database
    return back()->with('success', 'Foto berhasil dihapus.');
})->name('galeri-foto.destroy');
Route::resource('berita-file', BeritaAcaraFileController::class)->except(['show', 'edit', 'update']);
Route::resource('banners', BannerController::class)->except(['show', 'edit', 'update']);
Route::resource('sambutan', SambutanController::class)->except(['show']);
Route::resource('pendapatan', PendapatanController::class)->except(['show']);
Route::resource('apbdes', ApbdesController::class)->parameters([
    'apbdes' => 'apbdes'
]);
Route::resource('demografi', DemografiPendudukController::class);
Route::resource('rpjm', RpjmDesaController::class);
Route::resource('rpjm-program', RpjmProgramController::class)->only(['store', 'destroy']);
Route::resource('rkp', RkpDesaController::class)->except(['show']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
