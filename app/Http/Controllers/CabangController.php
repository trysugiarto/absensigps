<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class CabangController extends Controller
{
    public function index()
    {
        $cabang = DB::table('cabang')
                    ->orderBy('kode_cabang')
                    ->get();

        return view('cabang.index', compact('cabang'));
    }

    public function edit(Request $request)
    {
        $kode_cabang = $request->kode_cabang;

        $cabang = DB::table('cabang')
                    ->where('kode_cabang', $kode_cabang)
                    ->first();

        return view('cabang.edit', compact('cabang'));
    }
 
   public function update(Request $request)
{
    DB::table('cabang')
        ->where('kode_cabang', $request->kode_cabang_old)
        ->update([
            'kode_cabang'   => $request->kode_cabang,
            'nama_cabang'   => $request->nama_cabang,
            'lokasi_kantor' => $request->lokasi_kantor,
            'radius'        => $request->radius
        ]);

    return redirect('/cabang')
            ->with('success', 'Data berhasil diupdate');
}

       
    public function store(Request $request)
    {
        $kode_cabang   = $request->kode_cabang;
        $nama_cabang   = $request->nama_cabang;
        $lokasi_kantor = $request->lokasi_kantor;
        $radius        = $request->radius;

        $cek = DB::table('cabang')
                ->where('kode_cabang', $kode_cabang)
                ->count();

        if ($cek > 0) {
            return Redirect::back()
                    ->with(['warning' => 'Kode Cabang sudah terdaftar!']);
        }

        DB::table('cabang')->insert([
            'kode_cabang'   => $kode_cabang,
            'nama_cabang'   => $nama_cabang,
            'lokasi_kantor' => $lokasi_kantor,
            'radius'        => $radius
        ]);

        return redirect('/cabang')
                ->with('success', 'Data berhasil disimpan');
    }
    public function delete($kode_cabang)
{
    DB::table('cabang')
        ->where('kode_cabang', $kode_cabang)
        ->delete();

    return redirect('/cabang')
            ->with('success', 'Data berhasil dihapus');
}
}