<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class Jam_KerjaController extends Controller
{
    public function index()
    {
        $jam_kerja = DB::table('jam_kerja')
                    ->orderBy('kode_jam_kerja')
                    ->get();

        return view('jam_kerja.index', compact('jam_kerja'));
    }

    public function edit(Request $request)
{
    $kode_jam_kerja = $request->kode_jam_kerja;

    $jam_kerja = DB::table('jam_kerja')
        ->where('kode_jam_kerja', $kode_jam_kerja)
        ->first();

    return view('jam_kerja.edit', compact('jam_kerja'));
}
 
   public function update(Request $request)
{
    DB::table('jam_kerja')
    ->where('kode_jam_kerja', $request->kode_jam_kerja_old)
    ->update([
        'kode_jam_kerja'   => $request->kode_jam_kerja,
        'nama_jam_kerja'   => $request->nama_jam_kerja,
        'awal_jam_masuk'   => $request->awal_jam_masuk,
        'jam_masuk'        => $request->jam_masuk,
        'akhir_jam_masuk'  => $request->akhir_jam_masuk,
        'jam_pulang'       => $request->jam_pulang
    ]);

    return redirect('/jam_kerja')
            ->with('success', 'Data berhasil diupdate');
}

       
   public function store(Request $request)
{
    $request->validate([
        'kode_jam_kerja'  => 'required',
        'nama_jam_kerja'  => 'required',
        'awal_jam_masuk'  => 'required',
        'jam_masuk'       => 'required',
        'akhir_jam_masuk' => 'required',
        'jam_pulang'      => 'required',
    ]);

    $cek = DB::table('jam_kerja')
            ->where('kode_jam_kerja', $request->kode_jam_kerja)
            ->count();

    if ($cek > 0) {
        return Redirect::back()
                ->with('warning', 'Kode Jam Kerja sudah terdaftar!');
    }

    DB::table('jam_kerja')->insert([
        'kode_jam_kerja'  => $request->kode_jam_kerja,
        'nama_jam_kerja'  => $request->nama_jam_kerja,
        'awal_jam_masuk'  => $request->awal_jam_masuk,
        'jam_masuk'       => $request->jam_masuk,
        'akhir_jam_masuk' => $request->akhir_jam_masuk,
        'jam_pulang'      => $request->jam_pulang,
    ]);

    return redirect('/jam_kerja')
            ->with('success', 'Data berhasil disimpan');
}

    public function delete($kode_jam_kerja)
{
    DB::table('jam_kerja')
        ->where('kode_jam_kerja', $kode_jam_kerja)
        ->delete();

    return redirect('/jam_kerja')
            ->with('success', 'Data berhasil dihapus');
}
public function setjamkerja($nik)
{
    $karyawan = DB::table('karyawan')
        ->where('nik', $nik)
        ->first();

    $jam_kerja = DB::table('jam_kerja')
        ->orderBy('kode_jam_kerja')
        ->get();

    $cekjamkerja = DB::table('konfigurasi_jam_kerja')
        ->where('nik', $nik)
        ->count();

    if ($cekjamkerja > 0) {

        $setjamkerja = DB::table('konfigurasi_jam_kerja')
            ->where('nik', $nik)
            ->get();

        return view(
            'jam_kerja.editsetjamkerja',
            compact(
                'karyawan',
                'jam_kerja',
                'setjamkerja'
            )
        );
    }

    return view(
        'jam_kerja.setjamkerja',
        compact(
            'karyawan',
            'jam_kerja'
        )
    );
}

public function storesetjamkerja(Request $request)
{
    $nik = $request->nik;

    $hari = $request->hari;
    $kode_jam_kerja = $request->kode_jam_kerja;

    $data = [];

    for ($i = 0; $i < count($hari); $i++) {
        $data[] = [
            'nik' => $nik,
            'hari' => $hari[$i],
            'kode_jam_kerja' => $kode_jam_kerja[$i]
        ];
    }

    try {
        DB::table('konfigurasi_jam_kerja')
            ->where('nik', $nik)
            ->delete();

        DB::table('konfigurasi_jam_kerja')
            ->insert($data);

        return redirect('/karyawan')
            ->with('success', 'Jam kerja berhasil di setting');

    } catch (\Exception $e) {

        return redirect('/karyawan')
            ->with('warning', $e->getMessage());
    }
}
public function updatesetjamkerja(Request $request)
{
    $nik = $request->nik;

    $hari = $request->hari;
$kode_jam_kerja = $request->kode_jam_kerja;

    $data = [];

for ($i = 0; $i < count($hari); $i++) {
    $data[] = [
        'nik' => $nik,
        'hari' => $hari[$i],
        'kode_jam_kerja' => $kode_jam_kerja[$i]
    ];
}

    DB::beginTransaction();
    try {

        DB::table('konfigurasi_jam_kerja')
            ->where('nik', $nik)
            ->delete();

        DB::table('konfigurasi_jam_kerja')
            ->insert($data);
        
        DB::commit();

        return redirect('/karyawan')
            ->with(
                'success',
                'Jam kerja berhasil di setting'
            );

    } catch (\Exception $e) {

        return redirect('/karyawan')
            ->with(
                'warning',
                'Jam kerja gagal di setting'
            );
    }
}
}