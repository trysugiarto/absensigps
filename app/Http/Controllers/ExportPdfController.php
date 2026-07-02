<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Monitoring Presensi
    |--------------------------------------------------------------------------
    */
    public function monitoringPresensi(Request $request)
{
    $nik = $request->nik;
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    if (!empty($nik)) {
        return $this->exportDetailKaryawan(
            $nik,
            $bulan,
            $tahun
        );
    }

    return $this->exportRekapBulanan(
        $bulan,
        $tahun
    );
}

    /*
    |--------------------------------------------------------------------------
    | Detail Per Karyawan
    |--------------------------------------------------------------------------
    */
    private function exportDetailKaryawan(
        $nik,
        $bulan,
        $tahun
    )
    {
        $karyawan = DB::table('karyawan')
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
            ->select(
                'karyawan.*',
                'jabatan.nama_jabatan',
                'departemen.nama_dept'
            )
            ->where(
                'karyawan.nik',
                $nik
            )
            ->first();

        $historibulanini = DB::table('presensi')
            ->leftJoin(
                'lembur',
                function ($join) {
                    $join->on(
                        'presensi.nik',
                        '=',
                        'lembur.nik'
                    )
                    ->on(
                        'presensi.tgl_presensi',
                        '=',
                        'lembur.tanggal_lembur'
                    );
                }
            )
            ->leftJoin(
                'izin',
                function ($join) {
                    $join->on(
                        'presensi.nik',
                        '=',
                        'izin.nik'
                    )
                    ->whereRaw(
                        'presensi.tgl_presensi
                        BETWEEN izin.tgl_izin_dari
                        AND izin.tgl_izin_sampai'
                    );
                }
            )
            ->select(
                'presensi.*',
                'izin.status as status_izin',
                'lembur.jumlah_jam'
            )
            ->where(
                'presensi.nik',
                $nik
            )
            ->whereMonth(
                'presensi.tgl_presensi',
                $bulan
            )
            ->whereYear(
                'presensi.tgl_presensi',
                $tahun
            )
            ->orderBy(
                'presensi.tgl_presensi'
            )
            ->get();

        $pdf = Pdf::loadView(
            'export_pdf.index',
            compact(
                'karyawan',
                'historibulanini',
                'bulan',
                'tahun'
            )
        );

        $pdf->setPaper(
            'A4',
            'portrait'
        );

        return $pdf->download(
            'laporan-' .
            $nik .
            '-' .
            $bulan .
            '-' .
            $tahun .
            '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Rekap Semua Karyawan
    |--------------------------------------------------------------------------
    */
    private function exportRekapBulanan(
        $bulan,
        $tahun
    )
    {
        $karyawan = DB::table('karyawan')
            ->leftJoin(
                'jabatan',
                'karyawan.kode_jabatan',
                '=',
                'jabatan.kode_jabatan'
            )
            ->select(
                'karyawan.*',
                'jabatan.nama_jabatan'
            )
            ->orderBy(
                'nama_lengkap'
            )
            ->get();

        $pdf = Pdf::loadView(
            'export_pdf.rekap_bulanan',
            compact(
                'karyawan',
                'bulan',
                'tahun'
            )
        );

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        return $pdf->download(
            'rekap-presensi-' .
            $bulan .
            '-' .
            $tahun .
            '.pdf'
        );
    }
}