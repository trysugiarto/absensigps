<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatan = DB::table('jabatan')
            ->leftJoin(
                'departemen',
                'jabatan.kode_dept',
                '=',
                'departemen.kode_dept'
            )
            ->select(
                'jabatan.*',
                'departemen.nama_dept'
            )
            ->get();

        $departemen = DB::table('departemen')
            ->orderBy('nama_dept')
            ->get();

        return view(
            'jabatan.index',
            compact(
                'jabatan',
                'departemen'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_jabatan' => 'required|unique:jabatan,kode_jabatan',
            'nama_jabatan' => 'required',
            'kode_dept'    => 'required'
        ]);

        DB::table('jabatan')->insert([
            'kode_jabatan' => $request->kode_jabatan,
            'nama_jabatan' => $request->nama_jabatan,
            'kode_dept'    => $request->kode_dept
        ]);

        return redirect('/jabatan')->with([
            'success' => 'Data Jabatan Berhasil Disimpan'
        ]);
    }

    public function edit(Request $request)
    {
        $kode_jabatan = $request->kode_jabatan;

        $jabatan = DB::table('jabatan')
            ->where(
                'kode_jabatan',
                $kode_jabatan
            )
            ->first();

        $departemen = DB::table('departemen')
            ->orderBy('nama_dept')
            ->get();

        return view(
            'jabatan.edit',
            compact(
                'jabatan',
                'departemen'
            )
        );
    }

    public function update(Request $request)
    {
        $request->validate([
            'kode_jabatan' => 'required',
            'nama_jabatan' => 'required',
            'kode_dept'    => 'required'
        ]);

        /*
        =====================================
        UPDATE TABEL JABATAN
        =====================================
        */
        DB::table('jabatan')
            ->where(
                'kode_jabatan',
                $request->kode_jabatan_old
            )
            ->update([
                'kode_jabatan' => $request->kode_jabatan,
                'nama_jabatan' => $request->nama_jabatan,
                'kode_dept'    => $request->kode_dept
            ]);

        /*
        =====================================
        UPDATE TABEL KARYAWAN
        HANYA UPDATE KODE JABATAN
        =====================================
        */
        DB::table('karyawan')
            ->where(
                'kode_jabatan',
                $request->kode_jabatan_old
            )
            ->update([
                'kode_jabatan' => $request->kode_jabatan
            ]);

        return Redirect::back()->with([
            'success' => 'Data Jabatan Berhasil Diupdate'
        ]);
    }

    public function delete($kode_jabatan)
    {
        $jabatan = DB::table('jabatan')
            ->where(
                'kode_jabatan',
                $kode_jabatan
            )
            ->first();

        if (!$jabatan) {
            return redirect('/jabatan')->with([
                'warning' => 'Data jabatan tidak ditemukan'
            ]);
        }

        /*
        =====================================
        CEK APAKAH JABATAN MASIH DIPAKAI
        =====================================
        */
        $cek = DB::table('karyawan')
            ->where(
                'kode_jabatan',
                $kode_jabatan
            )
            ->count();

        if ($cek > 0) {
            return redirect('/jabatan')->with([
                'warning' => 'Jabatan masih digunakan oleh karyawan'
            ]);
        }

        DB::table('jabatan')
            ->where(
                'kode_jabatan',
                $kode_jabatan
            )
            ->delete();

        return redirect('/jabatan')->with([
            'success' => 'Data berhasil dihapus'
        ]);
    }
}