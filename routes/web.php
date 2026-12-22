<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dosen\AkunController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\ExportController;
use App\Http\Controllers\Dosen\KelasController;
use App\Http\Controllers\Dosen\MonitoringController;
use App\Http\Controllers\Dosen\NilaiController as DosenNilai;
use App\Http\Controllers\Dosen\SessionController;
use App\Http\Controllers\Mahasiswa\DashboardController as MhsDashboard;
use App\Http\Controllers\Mahasiswa\NilaiController as MhsNilai;
use App\Http\Controllers\Mahasiswa\PengumpulanController;
use App\Http\Controllers\Mahasiswa\UjianController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('home');

// ---------- GUEST ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// ---------- AUTH (semua role) ----------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->isDosen()
            ? redirect()->route('dosen.dashboard')
            : redirect()->route('mahasiswa.dashboard');
    })->name('dashboard');

    Route::get('/password/ganti', [PasswordChangeController::class, 'show'])->name('password.change');
    Route::post('/password/ganti', [PasswordChangeController::class, 'store'])->name('password.change.store');

    // Unduhan ZIP privat: pemilik atau dosen pengampu (diatur SubmissionPolicy).
    Route::get('/mahasiswa/zip/{submission}', [PengumpulanController::class, 'downloadZip'])->name('mahasiswa.zip.download');
});

// ---------- DOSEN ----------
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/', [DosenDashboard::class, 'index'])->name('dashboard');

    Route::get('/kelas/create', [KelasController::class, 'create'])->name('kelas.create');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
    Route::get('/kelas/{kelas}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    Route::post('/kelas/{kelas}/publish', [KelasController::class, 'publish'])->name('kelas.publish');

    Route::post('/kelas/{kelas}/sesi', [SessionController::class, 'open'])->name('sesi.open');
    Route::get('/sesi/{session}/projector', [SessionController::class, 'projector'])->name('sesi.projector');
    Route::post('/sesi/{session}/rotate', [SessionController::class, 'rotate'])->name('sesi.rotate');
    Route::post('/sesi/{session}/extend', [SessionController::class, 'extend'])->name('sesi.extend');
    Route::post('/sesi/{session}/close', [SessionController::class, 'close'])->name('sesi.close');
    Route::get('/sesi/{session}/status', [MonitoringController::class, 'status'])->name('sesi.status');
    Route::get('/sesi/{session}/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::post('/sesi/{session}/extra-time', [MonitoringController::class, 'extraTimeClass'])->name('monitoring.extra-class');

    Route::patch('/attempt/{attempt}/attendance', [MonitoringController::class, 'setAttendance'])->name('attempt.attendance');
    Route::post('/attempt/{attempt}/verify', [MonitoringController::class, 'verify'])->name('attempt.verify');
    Route::post('/attempt/{attempt}/extra-time', [MonitoringController::class, 'extraTime'])->name('attempt.extra');

    Route::get('/attempt/{attempt}/nilai', [DosenNilai::class, 'create'])->name('nilai.create');
    Route::post('/attempt/{attempt}/nilai', [DosenNilai::class, 'store'])->name('nilai.store');

    Route::post('/mahasiswa/{user}/reset-password', [AkunController::class, 'resetPassword'])->name('akun.reset');
    Route::delete('/mahasiswa/{user}', [AkunController::class, 'destroy'])->name('akun.destroy');

    Route::get('/sesi/{session}/export.xlsx', [ExportController::class, 'export'])->name('export.xlsx');
});

// ---------- MAHASISWA ----------
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [MhsDashboard::class, 'index'])->name('dashboard');
    Route::get('/ujian/{session}', [UjianController::class, 'show'])->name('ujian.show');
    Route::post('/ujian/{session}/start', [UjianController::class, 'start'])->name('ujian.start');
    Route::get('/ujian/{session}/status', [UjianController::class, 'status'])->name('ujian.status');
    Route::post('/pengumpulan/{attempt}', [PengumpulanController::class, 'store'])->name('pengumpulan.store');
    Route::get('/nilai', [MhsNilai::class, 'index'])->name('nilai.index');
});
