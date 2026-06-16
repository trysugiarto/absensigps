<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\EditProfileController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/proseslogin', [AuthController::class, 'proseslogin'])
    ->name('proseslogin');
/*
|--------------------------------------------------------------------------
| REDIRECT JIKA BUKA /proseslogin MANUAL
|--------------------------------------------------------------------------
*/

Route::get('/proseslogin', function () {
    return redirect('/');
});

/*
|--------------------------------------------------------------------------
| AUTH KARYAWAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:karyawan'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    Route::get('/logout', [AuthController::class, 'logout']);

    Route::get('/presensi/create', [PresensiController::class, 'create']);
    Route::post('/presensi/store', [PresensiController::class, 'store']);

    Route::get('/laporan', [PresensiController::class, 'laporan']);

    Route::get('/editprofile', [EditProfileController::class, 'index']);
    Route::post('/editprofile', [EditProfileController::class, 'update']);

    Route::get('/calendar', function () {
        return view('presensi.calendar');
    });

});

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return redirect('/');
});