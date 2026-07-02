<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = DB::table('departemen')
                        ->orderBy('kode_dept')
                        ->get();

        return view('departemen.index', compact('departemen'));
    }
     public function store(Request $request)
{
    $kode_dept = $request->kode_dept;
    $nama_dept = $request->nama_dept;

    $cek = DB::table('departemen')
            ->where('kode_dept', $kode_dept)
            ->count();

    if ($cek > 0) {
        return Redirect::back()
            ->with(['warning' => 'Kode Departemen sudah terdaftar!']);
    }

    DB::table('departemen')->insert([
        'kode_dept' => $kode_dept,
        'nama_dept' => $nama_dept
    ]);

    return redirect('/departemen')
        ->with('success', 'Data berhasil disimpan');
}

    public function edit(Request $request)
    {
        $kode_dept = $request->kode_dept;

        $departemen = DB::table('departemen')
                        ->where('kode_dept', $kode_dept)
                        ->first();

        return view('departemen.edit', compact('departemen'));
    }
    public function update(Request $request)
{
    DB::table('departemen')
        ->where('kode_dept', $request->kode_dept_old)
        ->update([
            'kode_dept' => $request->kode_dept,
            'nama_dept' => $request->nama_dept
        ]);

    return redirect('/departemen')
            ->with('success', 'Data berhasil diupdate');
}
public function delete($kode_dept)
{
    DB::table('departemen')
        ->where('kode_dept', $kode_dept)
        ->delete();

    return redirect('/departemen')
            ->with('success', 'Data berhasil dihapus');
}
}