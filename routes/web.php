<?php

use App\Http\Controllers\AbsensiPiketController;
use App\Http\Controllers\AbsensiSiswaController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AkunSiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalPiketController;
use App\Http\Controllers\KetepatanWaktuController;
use App\Http\Controllers\PasswordSiswaController;
use App\Http\Controllers\PortalSiswaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RekapanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaImportController;
use App\Http\Middleware\PaksaGantiPassword;
use App\Http\Middleware\PastikanRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/lupa-password', [AuthController::class, 'lupaPassword'])->name('password.help');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route(auth()->user()->berandaRoute()));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /* ===================== PEMBIMBING ===================== */
    Route::middleware(PastikanRole::class.':pembimbing')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/laporan', [DashboardController::class, 'laporan'])->name('dashboard.laporan');

        Route::get('/absensi-siswa', [AbsensiSiswaController::class, 'index'])->name('absensi-siswa.index');
        Route::post('/absensi-siswa', [AbsensiSiswaController::class, 'store'])->name('absensi-siswa.store');

        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::post('/siswa/{siswa}/nonaktif', [SiswaController::class, 'nonaktif'])->name('siswa.nonaktif');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
        Route::post('/siswa/import', [SiswaImportController::class, 'store'])->name('siswa.import');
        Route::get('/siswa/template', [SiswaImportController::class, 'template'])->name('siswa.template');

        Route::get('/absensi-piket', [AbsensiPiketController::class, 'index'])->name('absensi-piket.index');
        Route::post('/absensi-piket', [AbsensiPiketController::class, 'store'])->name('absensi-piket.store');
        Route::put('/absensi-piket/{piket}', [AbsensiPiketController::class, 'update'])->name('absensi-piket.update');
        Route::delete('/absensi-piket/{piket}', [AbsensiPiketController::class, 'destroy'])->name('absensi-piket.destroy');
        Route::get('/jadwal-piket', [JadwalPiketController::class, 'index'])->name('jadwal-piket.index');
        Route::post('/jadwal-piket', [JadwalPiketController::class, 'store'])->name('jadwal-piket.store');
        Route::delete('/jadwal-piket/{jadwal}', [JadwalPiketController::class, 'destroy'])->name('jadwal-piket.destroy');
        Route::post('/absensi-piket/verifikasi/{area}', [AbsensiPiketController::class, 'verifikasi'])->name('absensi-piket.verifikasi');

        Route::get('/rekapan', [RekapanController::class, 'index'])->name('rekapan.index');
        Route::get('/rekapan/export', [RekapanController::class, 'export'])->name('rekapan.export');

        Route::get('/ketepatan-waktu', [KetepatanWaktuController::class, 'index'])->name('ketepatan.index');
        Route::get('/ketepatan-waktu/pdf', [KetepatanWaktuController::class, 'pdf'])->name('ketepatan.pdf');

        Route::get('/catatan', [CatatanController::class, 'index'])->name('catatan.index');
        Route::post('/catatan', [CatatanController::class, 'store'])->name('catatan.store');
        Route::post('/catatan/{catatan}/kirim', [CatatanController::class, 'kirim'])->name('catatan.kirim');
        Route::delete('/catatan/{catatan}', [CatatanController::class, 'destroy'])->name('catatan.destroy');

        Route::get('/akun-siswa', [AkunSiswaController::class, 'index'])->name('akun-siswa.index');
        Route::post('/akun-siswa/buat-semua', [AkunSiswaController::class, 'buatSemua'])->name('akun-siswa.buat-semua');
        Route::post('/akun-siswa/{siswa}/reset', [AkunSiswaController::class, 'reset'])->name('akun-siswa.reset');

        Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });

    /* ================= ADMIN / DEVELOPER ================= */
    Route::middleware(PastikanRole::class.':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/rayon', [Admin\RayonController::class, 'index'])->name('rayon.index');
        Route::post('/rayon', [Admin\RayonController::class, 'store'])->name('rayon.store');
        Route::put('/rayon/{rayon}', [Admin\RayonController::class, 'update'])->name('rayon.update');
        Route::delete('/rayon/{rayon}', [Admin\RayonController::class, 'destroy'])->name('rayon.destroy');

        Route::get('/pembimbing', [Admin\PembimbingController::class, 'index'])->name('pembimbing.index');
        Route::post('/pembimbing', [Admin\PembimbingController::class, 'store'])->name('pembimbing.store');
        Route::put('/pembimbing/{pembimbing}', [Admin\PembimbingController::class, 'update'])->name('pembimbing.update');
        Route::delete('/pembimbing/{pembimbing}', [Admin\PembimbingController::class, 'destroy'])->name('pembimbing.destroy');

        Route::get('/siswa', [Admin\SiswaController::class, 'index'])->name('siswa.index');
        Route::post('/siswa', [Admin\SiswaController::class, 'store'])->name('siswa.store');
        Route::put('/siswa/{siswa}', [Admin\SiswaController::class, 'update'])->name('siswa.update');
        Route::post('/siswa/{siswa}/reset', [Admin\SiswaController::class, 'reset'])->name('siswa.reset');
        Route::delete('/siswa/{siswa}', [Admin\SiswaController::class, 'destroy'])->name('siswa.destroy');

        Route::get('/password', [Admin\PasswordController::class, 'form'])->name('password');
        Route::put('/password', [Admin\PasswordController::class, 'update'])->name('password.update');
    });

    /* ======================== SISWA ======================== */
    Route::middleware(PastikanRole::class.':siswa')->prefix('saya')->name('siswa.')->group(function () {
        // Ganti password: boleh diakses walau belum mengganti password awal
        Route::get('/password', [PasswordSiswaController::class, 'form'])->name('password');
        Route::put('/password', [PasswordSiswaController::class, 'update'])->name('password.update');

        // Halaman lain baru bisa dibuka setelah password awal diganti
        Route::middleware(PaksaGantiPassword::class)->group(function () {
            Route::get('/', [PortalSiswaController::class, 'beranda'])->name('beranda');
            Route::get('/absensi', [PortalSiswaController::class, 'absensi'])->name('absensi');
            Route::get('/piket', [PortalSiswaController::class, 'piket'])->name('piket');
            Route::get('/ketepatan-waktu', [PortalSiswaController::class, 'ketepatan'])->name('ketepatan');
            Route::get('/catatan', [PortalSiswaController::class, 'catatan'])->name('catatan');
            Route::get('/catatan/{catatan}', [PortalSiswaController::class, 'catatanShow'])->name('catatan.show');
        });
    });
});
