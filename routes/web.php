<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;

Route::get('/', function () {
    return view('auth.login');
});

Route::post('/proseslogin', [
    AuthController::class,
    'proseslogin'
])->name('proseslogin');

Route::middleware(['auth:karyawan'])->group(function () {

    Route::get('/dashboard', [
        PresensiController::class,
        'dashboard'
    ]);

    Route::get('/logout', [
        AuthController::class,
        'logout'
    ]);

    Route::get('/presensi/create', [
        PresensiController::class,
        'create'
    ]);

    Route::post('/presensi/store', [
        PresensiController::class,
        'store'
    ]);

    Route::get('/laporan', [
        PresensiController::class,
        'laporan'
    ]);

    Route::get('/laporan/exportpdf', [
        PresensiController::class,
        'exportpdf'
    ]);

    Route::get('/editprofile', [
        PresensiController::class,
        'editprofile'
    ]);

    Route::post('/presensi/{nik}/updateprofile', [
        PresensiController::class,
        'updateprofile'
    ]);

    Route::get('/calendar', function () {
        return view('presensi.calendar');
    });

});

Route::fallback(function () {
    return redirect('/');
});