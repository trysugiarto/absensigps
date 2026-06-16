<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function proseslogin(Request $request)
    {
        $credentials = [
            'nik' => $request->nik,
            'password' => $request->password
        ];

        if (Auth::guard('karyawan')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/dashboard');
        }

        return redirect('/')
            ->with('warning', 'NIK atau Password Salah');
    }

    public function logout(Request $request)
    {
        Auth::guard('karyawan')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}