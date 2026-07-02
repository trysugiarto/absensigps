<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {

            /*
            |--------------------------------------------------------------------------
            | Route Admin
            |--------------------------------------------------------------------------
            */

            if (
                $request->is('panel') ||
                $request->is('dashboardadmin') ||
                $request->is('karyawan*') ||
                $request->is('jabatan*') ||
                $request->is('departemen*') ||
                $request->is('cabang*') ||
                $request->is('jam_kerja*') ||
                $request->is('approval_izin*') ||
                $request->is('approval_lembur*') ||
                $request->is('monitoring_presensi*') ||
                $request->is('exportpdf*')
            ) {
                return route('loginadmin');
            }

            /*
            |--------------------------------------------------------------------------
            | Route Karyawan
            |--------------------------------------------------------------------------
            */

            return route('login');
        }
    }
}