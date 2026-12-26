<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Penyelenggara\AkunController;
use App\Http\Controllers\Penyelenggara\CheckinController;
use App\Http\Controllers\Penyelenggara\DashboardController as PenyelenggaraDashboard;
use App\Http\Controllers\Penyelenggara\EventController;
use App\Http\Controllers\Penyelenggara\ExportController;
use App\Http\Controllers\Penyelenggara\MonitoringController;
use App\Http\Controllers\Penyelenggara\ScoreController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboard;
use App\Http\Controllers\Peserta\HasilController;
use App\Http\Controllers\Peserta\RegistrationController;
use App\Http\Controllers\Peserta\SubmissionController;
use App\Http\Controllers\Peserta\TicketController;
use App\Http\Controllers\PublicEventController;
use Illuminate\Support\Facades\Route;

// ---------- PUBLIK ----------
Route::get('/', [PublicEventController::class, 'home'])->name('home');
Route::get('/events', [PublicEventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [PublicEventController::class, 'show'])->name('events.show');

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
        return auth()->user()->isPenyelenggara()
            ? redirect()->route('penyelenggara.dashboard')
            : redirect()->route('peserta.dashboard');
    })->name('dashboard');

    Route::get('/password/ganti', [PasswordChangeController::class, 'show'])->name('password.change');
    Route::post('/password/ganti', [PasswordChangeController::class, 'store'])->name('password.change.store');

    // Unduhan ZIP privat: pemilik atau penyelenggara event (diatur SubmissionPolicy).
    Route::get('/peserta/zip/{submission}', [SubmissionController::class, 'downloadZip'])->name('peserta.zip.download');
});

// ---------- PENYELENGGARA ----------
Route::middleware(['auth', 'role:penyelenggara'])->prefix('penyelenggara')->name('penyelenggara.')->group(function () {
    Route::get('/', [PenyelenggaraDashboard::class, 'index'])->name('dashboard');

    Route::get('/event/create', [EventController::class, 'create'])->name('event.create');
    Route::post('/event', [EventController::class, 'store'])->name('event.store');
    Route::get('/event/{event}', [EventController::class, 'show'])->name('event.show');
    Route::get('/event/{event}/edit', [EventController::class, 'edit'])->name('event.edit');
    Route::put('/event/{event}', [EventController::class, 'update'])->name('event.update');
    Route::delete('/event/{event}', [EventController::class, 'destroy'])->name('event.destroy');
    Route::post('/event/{event}/publish', [EventController::class, 'togglePublish'])->name('event.publish');
    Route::post('/event/{event}/publish-result', [EventController::class, 'publishResult'])->name('event.publish-result');

    Route::post('/event/{event}/checkin/open', [CheckinController::class, 'open'])->name('checkin.open');
    Route::get('/event/{event}/projector', [CheckinController::class, 'projector'])->name('checkin.projector');
    Route::post('/event/{event}/checkin/rotate', [CheckinController::class, 'rotate'])->name('checkin.rotate');
    Route::post('/event/{event}/checkin/extend', [CheckinController::class, 'extend'])->name('checkin.extend');
    Route::post('/event/{event}/checkin/close', [CheckinController::class, 'close'])->name('checkin.close');
    Route::get('/event/{event}/status', [MonitoringController::class, 'status'])->name('event.status');
    Route::get('/event/{event}/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');

    Route::patch('/registrasi/{registration}/kehadiran', [MonitoringController::class, 'setAttendance'])->name('registration.attendance');
    Route::post('/registrasi/{registration}/verifikasi', [MonitoringController::class, 'verify'])->name('registration.verify');
    Route::delete('/registrasi/{registration}', [MonitoringController::class, 'removeRegistration'])->name('registration.remove');

    Route::get('/registrasi/{registration}/skor', [ScoreController::class, 'create'])->name('skor.create');
    Route::post('/registrasi/{registration}/skor', [ScoreController::class, 'store'])->name('skor.store');

    Route::post('/peserta/{user}/reset-password', [AkunController::class, 'resetPassword'])->name('akun.reset');

    Route::get('/event/{event}/export.xlsx', [ExportController::class, 'export'])->name('export.xlsx');
});

// ---------- PESERTA ----------
Route::middleware(['auth', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/', [PesertaDashboard::class, 'index'])->name('dashboard');

    Route::post('/event/{event}/daftar', [RegistrationController::class, 'register'])->name('event.register');
    Route::delete('/registrasi/{registration}/batal', [RegistrationController::class, 'cancel'])->name('registration.cancel');

    Route::get('/tiket/{registration}', [TicketController::class, 'show'])->name('tiket.show');
    Route::get('/tiket/{registration}/status', [TicketController::class, 'status'])->name('tiket.status');
    Route::post('/tiket/{registration}/checkin', [TicketController::class, 'checkIn'])->name('tiket.checkin');
    Route::post('/karya/{registration}', [SubmissionController::class, 'store'])->name('karya.store');

    Route::get('/hasil', [HasilController::class, 'index'])->name('hasil.index');
});
