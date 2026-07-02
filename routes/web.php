<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\UserAdminController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\Jam_KerjaController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ExportPdfController;

/*
|--------------------------------------------------------------------------
| Guest Karyawan
|--------------------------------------------------------------------------
*/

Route::middleware(['guest:karyawan'])->group(function () {

    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/proseslogin', [
        AuthController::class,
        'proseslogin'
    ])->name('proseslogin');
});

/*
|--------------------------------------------------------------------------
| Guest Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['guest:admin'])->group(function () {

    Route::get('/panel', function () {
        return view('auth.loginadmin');
    })->name('loginadmin');

    Route::post('/prosesloginadmin', [
        AuthController::class,
        'prosesloginadmin'
    ])->name('prosesloginadmin');
});
Route::middleware(['auth:admin'])->group(function () {

    Route::get('/dashboardadmin', [
        DashboardController::class,
        'dashboardadmin'
    ]);

    /*
    |--------------------------------------------------------------------------
    | User Admin
    |--------------------------------------------------------------------------
    */

    Route::get('/user_admin', [
        UserAdminController::class,
        'index'
    ]);

    Route::post('/user_admin/store', [
        UserAdminController::class,
        'store'
    ]);

    Route::post('/user_admin/edit', [
        UserAdminController::class,
        'edit'
    ]);

    Route::post('/user_admin/resetpassword/{id}', [
        UserAdminController::class,
        'resetpassword'
    ]);

    Route::post('/user_admin/update', [
        UserAdminController::class,
        'update'
    ]);

    Route::post('/user_admin/delete/{id}', [
        UserAdminController::class,
        'delete'
    ]);

    Route::get('/logoutadmin', [
        AuthController::class,
        'logoutadmin'
    ]);
});

/*
|--------------------------------------------------------------------------
| Karyawan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:karyawan'])->group(function () {

    Route::get('/dashboard', [
        PresensiController::class,
        'dashboard'
    ])->name('dashboard');

    Route::get('/logout', [
        AuthController::class,
        'proseslogout'
    ])->name('logout');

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

    Route::get('/alternatif', function () {
        return view('presensi.alternatif');
    });

    Route::get('/calendar', [
        PresensiController::class,
        'calendar'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Izin
    |--------------------------------------------------------------------------
    */

    Route::get('/izin', [
        PresensiController::class,
        'izin'
    ]);

    Route::get('/izin/create', [
        PresensiController::class,
        'createIzin'
    ]);

    Route::post('/izin/store', [
        PresensiController::class,
        'storeIzin'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Lembur
    |--------------------------------------------------------------------------
    */

    Route::get('/lembur', [
        PresensiController::class,
        'lembur'
    ]);

    Route::get('/lembur/create', [
        PresensiController::class,
        'createLembur'
    ]);

    Route::post('/lembur/store', [
        PresensiController::class,
        'storeLembur'
    ]);
});

/*
|--------------------------------------------------------------------------
| ADMINISTRATOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin'])->group(function () {

    Route::get('/dashboardadmin', [
        DashboardController::class,
        'index'
    ])->name('dashboardadmin');

    Route::get('/logoutadmin', [
        AuthController::class,
        'proseslogoutadmin'
    ])->name('logoutadmin');

    /*
    |--------------------------------------------------------------------------
    | Karyawan
    |--------------------------------------------------------------------------
    */

    Route::get('/karyawan', [
        KaryawanController::class,
        'index'
    ]);

    Route::post('/karyawan/store', [
        KaryawanController::class,
        'store'
    ]);

    Route::post('/karyawan/edit', [
        KaryawanController::class,
        'edit'
    ]);

    Route::post('/karyawan/update', [
        KaryawanController::class,
        'update'
    ]);

    Route::post('/karyawan/delete/{nik}', [
        KaryawanController::class,
        'delete'
    ]);

    Route::post('/karyawan/resetpassword/{nik}', [
        KaryawanController::class,
        'resetpassword'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Departemen
    |--------------------------------------------------------------------------
    */

    Route::get('/departemen', [
        DepartemenController::class,
        'index'
    ]);

    Route::post('/departemen/store', [
        DepartemenController::class,
        'store'
    ]);

    Route::post('/departemen/edit', [
        DepartemenController::class,
        'edit'
    ]);

    Route::post('/departemen/update', [
        DepartemenController::class,
        'update'
    ]);

    Route::post('/departemen/{kode_dept}/delete', [
        DepartemenController::class,
        'delete'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Cabang
    |--------------------------------------------------------------------------
    */

    Route::get('/cabang', [
        CabangController::class,
        'index'
    ]);

    Route::post('/cabang/store', [
        CabangController::class,
        'store'
    ]);

    Route::post('/cabang/edit', [
        CabangController::class,
        'edit'
    ]);

    Route::post('/cabang/update', [
        CabangController::class,
        'update'
    ]);

    Route::post('/cabang/{kode_cabang}/delete', [
        CabangController::class,
        'delete'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Jabatan
    |--------------------------------------------------------------------------
    */

    Route::get('/jabatan', [
        JabatanController::class,
        'index'
    ]);

    Route::post('/jabatan/store', [
        JabatanController::class,
        'store'
    ]);

    Route::post('/jabatan/edit', [
        JabatanController::class,
        'edit'
    ]);

    Route::post('/jabatan/update', [
        JabatanController::class,
        'update'
    ]);

    Route::post('/jabatan/{kode_jabatan}/delete', [
        JabatanController::class,
        'delete'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Jam Kerja
    |--------------------------------------------------------------------------
    */

    Route::get('/jam_kerja', [
        Jam_KerjaController::class,
        'index'
    ]);

    Route::post('/jam_kerja/store', [
        Jam_KerjaController::class,
        'store'
    ]);

    Route::post('/jam_kerja/edit', [
        Jam_KerjaController::class,
        'edit'
    ]);

    Route::post('/jam_kerja/update', [
        Jam_KerjaController::class,
        'update'
    ]);

    Route::post('/jam_kerja/{kode_jam_kerja}/delete', [
        Jam_KerjaController::class,
        'delete'
    ]);

    Route::get('/jam_kerja/setjamkerja/{nik}', [
        Jam_KerjaController::class,
        'setjamkerja'
    ]);

    Route::post('/jam_kerja/storesetjamkerja', [
        Jam_KerjaController::class,
        'storesetjamkerja'
    ]);

    Route::post('/jam_kerja/updatesetjamkerja', [
        Jam_KerjaController::class,
        'updatesetjamkerja'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Approval Izin
    |--------------------------------------------------------------------------
    */

    Route::get('/approval_izin', [
        IzinController::class,
        'index'
    ]);

    Route::post('/approval_izin/store', [
        IzinController::class,
        'storeApproval'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Approval Lembur
    |--------------------------------------------------------------------------
    */

    Route::get('/approval_lembur', [
        LemburController::class,
        'index'
    ]);

    Route::post('/approval_lembur/store', [
        LemburController::class,
        'storeApproval'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Monitoring Presensi
    |--------------------------------------------------------------------------
    */

    Route::match(['get','post'],
        '/monitoring_presensi',
        [MonitoringController::class,'index']
    );
    Route::post('/tampilkanpeta', [MonitoringController::class, 'tampilkanpeta']);

    /*
    |--------------------------------------------------------------------------
    | Export PDF
    |--------------------------------------------------------------------------
    */

    Route::prefix('exportpdf')->group(function () {

        Route::get(
            '/monitoring-presensi',
            [ExportPdfController::class,'monitoringPresensi']
        )->name('exportpdf.monitoring');

        Route::get(
            '/lembur',
            [ExportPdfController::class,'lembur']
        )->name('exportpdf.lembur');

        Route::get(
            '/izin',
            [ExportPdfController::class,'izin']
        )->name('exportpdf.izin');
    });
});



/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return redirect('/');
});