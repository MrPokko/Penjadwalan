<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KategoriDokterController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\RuanganLengkapController;
use App\Http\Controllers\JanjiTemuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'landingIndex'])->name('landing');
Route::get('/about', [LandingController::class, 'landingAbout'])->name('about');
Route::get('/service', [LandingController::class, 'landingService'])->name('service');
Route::get('/contact', [LandingController::class, 'landingContact'])->name('contact');

Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login-post', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', function () {
        return view('frontend.auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'store'])->name('register.store');
});

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('/jadwal', [LandingController::class, 'landingJadwal'])->name('jadwal');
    Route::post('/jadwal-janji-temu', [LandingController::class, 'storeJanjiTemu'])->name('store.janji-temu');;

    Route::post('/profile-pasien', [LandingController::class, 'pasienUpdate'])->name('profile-pasien.update');
    Route::get('/profile-pasien',  [LandingController::class, 'landingProfilePasien'])->name('profile-pasien');
    Route::get('/history',  [LandingController::class, 'landingHistory'])->name('history');

    Route::get('/get-data-detail-janjitemu/{id}', [LandingController::class, 'detailHistory'])->name('detail-history');
    Route::get('/get-data-role', [RoleController::class, 'data'])->name('role.data');
    Route::get('/get-data-user', [UserController::class, 'userData'])->name('user.data');
    Route::get('/get-data-pasien', [PasienController::class, 'data'])->name('pasien.data');
    Route::get('/get-data-kategori-dokter', [KategoriDokterController::class, 'data'])->name('kategori-dokter.data');
    Route::get('/get-data-dokter', [DokterController::class, 'data'])->name('dokter.data');
    Route::get('/get-data-dokter-filter/{id}', [DokterController::class, 'getDokterFilter'])->name('dokter-filter.data');

    Route::get('/get-data-ruangan', [RuanganController::class, 'data'])->name('ruangan.data');
    Route::get('/get-data-jadwal-dokter', [JadwalDokterController::class, 'data'])->name('jadwal-dokter.data');
    Route::get('/get-data-ruangan-lengkap', [RuanganLengkapController::class, 'data'])->name('ruangan-lengkap.data');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('setting')->group(function () {
        Route::resource('user', UserController::class);
        Route::resource('role', RoleController::class);
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.aktivitas.index');
    });

    Route::prefix('pasien')->group(function () {
        Route::resource('pasien', PasienController::class);
    });

    Route::prefix('dokter')->group(function () {
        Route::resource('kategori-dokter', KategoriDokterController::class);
        Route::resource('dokter', DokterController::class);
        Route::resource('ruangan', RuanganController::class);
        Route::resource('jadwal-dokter', JadwalDokterController::class);
        Route::get('/janji-temu', [JanjiTemuController::class, 'index'])->name('janji-temu.index');
        Route::get('/janji-temu/{id}', [JanjiTemuController::class, 'show'])->name('janji-temu.show');
        Route::post('/janji-temu/{id}/verif', [JanjiTemuController::class, 'verif'])->name('janji-temu.verif');
    });


    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update-password', [ProfileController::class, 'update'])->name('profile.updatePassword');
    Route::post('/profile/update-image', [ProfileController::class, 'updateImg'])->name('profile.updateImage');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
