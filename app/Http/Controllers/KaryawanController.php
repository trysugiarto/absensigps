<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('karyawan')
            ->select(
                'karyawan.*',
                'jabatan.nama_jabatan',
                'departemen.nama_dept',
                'cabang.nama_cabang'
            )
            ->leftJoin(
                'jabatan',
                'karyawan.kode_jabatan',
                '=',
                'jabatan.kode_jabatan'
            )
            ->leftJoin(
                'departemen',
                'jabatan.kode_dept',
                '=',
                'departemen.kode_dept'
            )
            ->leftJoin(
                'cabang',
                'karyawan.kode_cabang',
                '=',
                'cabang.kode_cabang'
            )
            ->orderBy(
                'karyawan.nama_lengkap'
            );

        if (!empty($request->nama_karyawan)) {
            $query->where(
                'karyawan.nama_lengkap',
                'like',
                '%' . $request->nama_karyawan . '%'
            );
        }

        if (!empty($request->jabatan)) {
            $query->where(
                'karyawan.kode_jabatan',
                $request->jabatan
            );
        }

        $karyawan = $query->paginate(8);

        $jabatan = DB::table('jabatan')
            ->orderBy('nama_jabatan')
            ->get();

        $departemen = DB::table('departemen')
            ->orderBy('nama_dept')
            ->get();

        $cabang = DB::table('cabang')
            ->orderBy('nama_cabang')
            ->get();

        return view(
            'karyawan.index',
            compact(
                'karyawan',
                'jabatan',
                'departemen',
                'cabang'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'           => 'required|numeric|unique:karyawan,nik',
            'nama_lengkap'  => 'required',
            'kode_jabatan'  => 'required',
            'kode_cabang'   => 'required',
            'no_hp'         => 'required'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {

            $foto = $request->nik . "." .
                    $request->file('foto')
                    ->getClientOriginalExtension();

            $request->file('foto')->move(
                public_path(
                    'storage/uploads/karyawan'
                ),
                $foto
            );
        }

        DB::table('karyawan')->insert([
            'nik'            => $request->nik,
            'nama_lengkap'   => $request->nama_lengkap,
            'kode_jabatan'   => $request->kode_jabatan,
            'kode_cabang'    => $request->kode_cabang,
            'no_hp'          => $request->no_hp,
            'foto'           => $foto,
            'password'       => Hash::make('12345'),
            'remember_token' => ''
        ]);

        return Redirect::back()->with(
            'success',
            'Data berhasil disimpan'
        );
    }

    public function edit(Request $request)
{
    $nik = $request->nik;

    $karyawan = DB::table('karyawan')
        ->where('nik',$nik)
        ->first();

    $jabatan = DB::table('jabatan')->get();
    $departemen = DB::table('departemen')->get();
    $cabang = DB::table('cabang')->get();

    return view(
        'karyawan.edit',
        compact(
            'karyawan',
            'jabatan',
            'departemen',
            'cabang'
        )
    );
}

    public function update(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required',
            'kode_jabatan'  => 'required',
            'kode_cabang'   => 'required',
            'no_hp'         => 'required'
        ]);

        $nik = $request->nik;

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'kode_jabatan' => $request->kode_jabatan,
            'kode_cabang'  => $request->kode_cabang,
            'no_hp'        => $request->no_hp
        ];

        if ($request->hasFile('foto')) {

            $karyawan = DB::table('karyawan')
                ->where(
                    'nik',
                    $nik
                )
                ->first();

            if (
                $karyawan &&
                $karyawan->foto &&
                file_exists(
                    public_path(
                        'storage/uploads/karyawan/' .
                        $karyawan->foto
                    )
                )
            ) {
                unlink(
                    public_path(
                        'storage/uploads/karyawan/' .
                        $karyawan->foto
                    )
                );
            }

            $foto = $nik . "." .
                    $request->file('foto')
                    ->getClientOriginalExtension();

            $request->file('foto')->move(
                public_path(
                    'storage/uploads/karyawan'
                ),
                $foto
            );

            $data['foto'] = $foto;
        }

        DB::table('karyawan')
            ->where(
                'nik',
                $nik
            )
            ->update($data);

        return Redirect::back()->with(
            'success',
            'Data berhasil diupdate'
        );
    }

    public function delete($nik)
    {
        $karyawan = DB::table('karyawan')
            ->where(
                'nik',
                $nik
            )
            ->first();

        if (
            $karyawan &&
            $karyawan->foto &&
            file_exists(
                public_path(
                    'storage/uploads/karyawan/' .
                    $karyawan->foto
                )
            )
        ) {
            unlink(
                public_path(
                    'storage/uploads/karyawan/' .
                    $karyawan->foto
                )
            );
        }

        DB::table('karyawan')
            ->where(
                'nik',
                $nik
            )
            ->delete();

        return Redirect::back()->with(
            'success',
            'Data berhasil dihapus'
        );
    }

    public function resetpassword($nik)
    {
        DB::table('karyawan')
            ->where(
                'nik',
                $nik
            )
            ->update([
                'password' => Hash::make('12345')
            ]);

        return Redirect::back()->with(
            'success',
            'Password berhasil direset menjadi 12345'
        );
    }
}