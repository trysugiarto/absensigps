<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function proseslogin(Request $request)
    {
        if (Auth::guard('karyawan')->attempt([
            'nik' => $request->nik,
            'password' => $request->password
        ])) {

            return redirect('/dashboard');
        }

        return redirect('/')
            ->with('warning', 'NIK atau Password Salah');
    }

    public function proseslogout()
{
    Auth::guard('karyawan')->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
}

    public function prosesloginadmin(Request $request)
{
    if (Auth::guard('admin')->attempt([
        'email' => $request->email,
        'password' => $request->password
    ])) {

        return redirect('/dashboardadmin');
    }

    return redirect('/panel')
        ->with('danger', 'Email atau Password Salah');
}

public function proseslogoutadmin()
{
    Auth::guard('admin')->logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/panel');
}
}