<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\EditProfileController;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/proseslogin', [
    AuthController::class,
    'proseslogin'
])->name('proseslogin');

Route::get('/proseslogin', function () {
    return redirect('/');
});

Route::middleware(['auth:karyawan'])->group(function () {

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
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
        EditProfileController::class,
        'index'
    ]);

    Route::post('/editprofile', [
        EditProfileController::class,
        'update'
    ]);

    Route::get('/calendar', function () {
        return view('presensi.calendar');
    });

});

Route::fallback(function () {
    return redirect('/');
});