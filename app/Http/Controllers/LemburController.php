<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LemburController extends Controller
{
    public function index(Request $request)
{
    $query = DB::table('lembur')
        ->join('karyawan','lembur.nik','=','karyawan.nik')
        ->leftJoin(
            'jabatan',
            'karyawan.kode_jabatan',
            '=',
            'jabatan.kode_jabatan'
        )
        ->select(
            'lembur.*',
            'karyawan.nama_lengkap',
            'jabatan.nama_jabatan as jabatan'
        );

    if($request->nama_karyawan){
        $query->where(
            'karyawan.nama_lengkap',
            'like',
            '%'.$request->nama_karyawan.'%'
        );
    }

    if($request->bulan){
        $query->whereMonth(
            'lembur.tanggal_lembur',
            $request->bulan
        );
    }

    if($request->tahun){
        $query->whereYear(
            'lembur.tanggal_lembur',
            $request->tahun
        );
    }

    $lembur = $query
        ->orderBy('tanggal_lembur','desc')
        ->get();

    return view(
        'approval_lembur.index',
        compact('lembur')
    );
}

    /*
    |--------------------------------------------------------------------------
    | Simpan Approval Lembur
    |--------------------------------------------------------------------------
    */
    public function storeApproval(Request $request)
    {
        DB::table('lembur')
            ->where(
                'id',
                $request->id
            )
            ->update([
                'approval_status' => $request->approval_status,
                'approved_by'     => auth()->user()->name ?? 'Administrator',
                'approved_at'     => now()
            ]);

        return redirect('/approval_lembur')
            ->with(
                'success',
                'Approval lembur berhasil disimpan'
            );
    }
}