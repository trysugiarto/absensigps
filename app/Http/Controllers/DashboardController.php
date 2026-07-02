<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariini = date("Y-m-d");

        $jmlkaryawan = DB::table('karyawan')->count();

        $hadirhariini = DB::table('presensi')
            ->whereDate('tgl_presensi', $hariini)
            ->count();

        $karyawansakit = DB::table('izin')
    ->where('approval_status', 1)
    ->whereIn('status', ['s', 'S'])
    ->distinct()
    ->count('nik');

        $karyawanizin = DB::table('izin')
    ->where('approval_status', 1)
    ->whereIn('status', ['i', 'I', 'c', 'C'])
    ->distinct()
    ->count('nik');

        $terlambat = DB::table('presensi')
            ->whereDate('tgl_presensi', $hariini)
            ->where('keterangan_in', 'Terlambat')
            ->count();

        $belumpulang = DB::table('presensi')
            ->whereDate('tgl_presensi', $hariini)
            ->whereNull('jam_out')
            ->count();

        $presensihariini = DB::table('presensi')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->whereDate('tgl_presensi', $hariini)
            ->select(
                'presensi.*',
                'karyawan.nama_lengkap'
            )
            ->get();

        $rekappresensi = DB::table('presensi')
    ->selectRaw("
        COUNT(nik) as jmlhadir,
        SUM(
            CASE
                WHEN keterangan_in = 'Terlambat'
                THEN 1
                ELSE 0
            END
        ) as jmlterlambat
    ")
    ->whereDate('tgl_presensi', $hariini)
    ->first();

        return view('dashboard.dashboardadmin', compact(
            'jmlkaryawan',
            'hadirhariini',
            'terlambat',
            'belumpulang',
            'presensihariini',
            'rekappresensi',
            'karyawansakit',
            'karyawanizin'
        ));
    }
}