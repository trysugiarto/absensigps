<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index(Request $request)
{
    // Data karyawan untuk dropdown
    $karyawan = DB::table('karyawan')
        ->orderBy('nama_lengkap')
        ->get();

    $query = DB::table('presensi')
        ->join(
            'karyawan',
            'presensi.nik',
            '=',
            'karyawan.nik'
        )
        ->leftJoin(
            'jabatan',
            'karyawan.kode_jabatan',
            '=',
            'jabatan.kode_jabatan'
        )
        ->leftJoin(
            'lembur',
            function ($join) {
                $join->on(
                    'presensi.nik',
                    '=',
                    'lembur.nik'
                )->on(
                    'presensi.tgl_presensi',
                    '=',
                    'lembur.tanggal_lembur'
                );
            }
        )
        ->select(
            'presensi.*',
            'karyawan.nama_lengkap',
            'karyawan.nik',
            'jabatan.nama_jabatan as jabatan',
            'lembur.jumlah_jam'
        );

    // Filter Karyawan
    if (!empty($request->nik)) {
        $query->where('presensi.nik', $request->nik);
    }

    // Filter Bulan
    if (!empty($request->bulan)) {
        $query->whereMonth(
            'presensi.tgl_presensi',
            $request->bulan
        );
    }

    // Filter Tahun
    if (!empty($request->tahun)) {
        $query->whereYear(
            'presensi.tgl_presensi',
            $request->tahun
        );
    }

    // Pagination
    $presensi = $query
        ->orderBy('presensi.tgl_presensi', 'desc')
        ->paginate(10);

    return view(
        'monitoring_presensi.index',
        [
            'presensi' => $presensi,
            'karyawan' => $karyawan,
            'nik'      => $request->nik,
            'bulan'    => $request->bulan,
            'tahun'    => $request->tahun
        ]
    );
}
   public function tampilkanpeta(Request $request)
{
    $presensi = DB::table('presensi')
        ->join('karyawan','presensi.nik','=','karyawan.nik')
        ->join('cabang','karyawan.kode_cabang','=','cabang.kode_cabang')
        ->select(
            'presensi.*',
            'karyawan.nama_lengkap',
            'cabang.nama_cabang',
            'cabang.lokasi_kantor',
            'cabang.radius'
        )
        ->where('presensi.id',$request->id)
        ->first();

    return view('presensi.showmap', compact('presensi'));
}
}