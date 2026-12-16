<?php

use App\Http\Controllers\Asrama\AuthController;
use App\Http\Controllers\Asrama\PasswordController;
use App\Http\Controllers\Asrama\Penghuni\HabitController;
use App\Http\Controllers\Asrama\Penghuni\HomeController;
use App\Http\Controllers\Asrama\Penghuni\PiketController;
use App\Http\Controllers\Asrama\Spv\DashboardController;
use App\Http\Controllers\Asrama\Spv\HabitSettingController;
use App\Http\Controllers\Asrama\Spv\RecapController;
use App\Http\Controllers\Asrama\Spv\ResidentController;
use App\Http\Controllers\Asrama\Spv\RoomController;
use App\Http\Controllers\Asrama\Spv\ScheduleController;
use App\Http\Controllers\Asrama\Spv\VerifyController;
use App\Http\Middleware\Asrama\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'show']);
Route::get('/masuk', [AuthController::class, 'show'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('asrama.login.submit');
Route::post('/lupa-sandi', [PasswordController::class, 'requestReset'])->middleware('throttle:5,1')->name('asrama.password.forgot');
Route::post('/keluar', [AuthController::class, 'logout'])->name('asrama.logout');

// Pengguna (penghuni)
Route::middleware(EnsureRole::class.':penghuni')->prefix('app')->name('app.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/habit', [HabitController::class, 'index'])->name('habit');
    Route::post('/habit', [HabitController::class, 'store'])->name('habit.store');
    Route::get('/piket', [PiketController::class, 'index'])->name('piket');
    Route::post('/piket/token', [PiketController::class, 'tokens'])->name('piket.token');
    Route::post('/piket/bukti', [PiketController::class, 'store'])->name('piket.store');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password');
    Route::put('/password', [PasswordController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
});

// SPV (pengurus)
Route::middleware(EnsureRole::class.':pengurus')->prefix('spv')->name('spv.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/rekap', [RecapController::class, 'index'])->name('rekap');
    Route::get('/rekap/export', [RecapController::class, 'export'])->name('rekap.export');
    Route::get('/rekap/{resident}', [RecapController::class, 'show'])->name('rekap.show');
    Route::get('/verifikasi', [VerifyController::class, 'index'])->name('verifikasi');
    Route::post('/verifikasi/{schedule}/setujui', [VerifyController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{schedule}/tolak', [VerifyController::class, 'reject'])->name('verifikasi.reject');
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('jadwal.destroy');
    Route::get('/penghuni', [ResidentController::class, 'index'])->name('penghuni');
    Route::get('/penghuni/tambah', [ResidentController::class, 'create'])->name('penghuni.create');
    Route::post('/penghuni', [ResidentController::class, 'store'])->name('penghuni.store');
    Route::get('/penghuni/{resident}/edit', [ResidentController::class, 'edit'])->name('penghuni.edit');
    Route::put('/penghuni/{resident}', [ResidentController::class, 'update'])->name('penghuni.update');
    Route::post('/penghuni/{resident}/status', [ResidentController::class, 'toggle'])->name('penghuni.toggle');
    Route::post('/penghuni/reset-sandi/{resetRequest}/selesai', [ResidentController::class, 'resolveReset'])->name('penghuni.reset.resolve');
    Route::post('/penghuni/reset-sandi/{resetRequest}/tolak', [ResidentController::class, 'dismissReset'])->name('penghuni.reset.dismiss');
    Route::get('/kamar', [RoomController::class, 'index'])->name('kamar');
    Route::put('/kamar/{room}', [RoomController::class, 'update'])->name('kamar.update');
    Route::post('/kamar/{room}/penghuni', [RoomController::class, 'assignResident'])->name('kamar.assign');
    Route::delete('/kamar/{room}/penghuni/{resident}', [RoomController::class, 'removeResident'])->name('kamar.remove');
    Route::get('/habit', [HabitSettingController::class, 'index'])->name('habit');
    Route::post('/habit', [HabitSettingController::class, 'store'])->name('habit.store');
    Route::put('/habit/{habit}', [HabitSettingController::class, 'update'])->name('habit.update');
    Route::post('/habit/{habit}/geser', [HabitSettingController::class, 'move'])->name('habit.move');
    Route::post('/habit/{habit}/target', [HabitSettingController::class, 'target'])->name('habit.target');
    Route::put('/habit/{habit}/target/{target}', [HabitSettingController::class, 'updateTarget'])->name('habit.target.update');
    Route::delete('/habit/{habit}/target/{target}', [HabitSettingController::class, 'destroyTarget'])->name('habit.target.destroy');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password');
    Route::put('/password', [PasswordController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
});
