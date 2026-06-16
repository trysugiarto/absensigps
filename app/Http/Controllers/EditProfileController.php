<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Karyawan;

class EditProfileController extends Controller
{
    public function index()
    {
        $karyawan = Auth::guard('karyawan')->user();

        if (!$karyawan) {
            return redirect('/');
        }

        return view('presensi.editprofile', compact('karyawan'));
    }

    public function update(Request $request)
    {
        $karyawan = Auth::guard('karyawan')->user();

        if (!$karyawan) {
            return redirect('/');
        }

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp' => $request->no_hp,
        ];

        if ($request->password != null && $request->password != '') {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            $foto = $karyawan->nik . '.' . $request->file('foto')->getClientOriginalExtension();

            $request->file('foto')->move(
                public_path('uploads/karyawan'),
                $foto
            );

            $data['foto'] = $foto;
        }

        Karyawan::where('nik', $karyawan->nik)->update($data);

        return redirect('/editprofile')->with('success', 'Profil berhasil diperbarui');
    }
}