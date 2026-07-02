<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IzinController extends Controller
{
    public function index(Request $request)
{
    $query = DB::table('izin')
        ->join('karyawan','izin.nik','=','karyawan.nik')
        ->leftJoin('jabatan',
            'karyawan.kode_jabatan',
            '=',
            'jabatan.kode_jabatan'
        )
        ->select(
            'izin.*',
            'karyawan.nama_lengkap',
            'jabatan.nama_jabatan as jabatan'
        );

    // Filter Nama Karyawan
    if(!empty($request->nama_karyawan)){
        $query->where(
            'karyawan.nama_lengkap',
            'like',
            '%'.$request->nama_karyawan.'%'
        );
    }

    // Filter Bulan
    if(!empty($request->bulan)){
        $query->whereMonth(
            'izin.tgl_izin_dari',
            $request->bulan
        );
    }

    // Filter Tahun
    if(!empty($request->tahun)){
        $query->whereYear(
            'izin.tgl_izin_dari',
            $request->tahun
        );
    }

    $izin = $query
            ->orderBy('izin.tgl_izin_dari','desc')
            ->get();

    return view(
        'approval_izin.index',
        compact('izin')
    );
}
public function approve($id)
{
    DB::table('izin')
        ->where('id',$id)
        ->update([
            'approval_status' => 1
        ]);

    return back()->with(
        'success',
        'Pengajuan izin berhasil disetujui'
    );
}

public function reject($id)
{
    DB::table('izin')
        ->where('id',$id)
        ->update([
            'approval_status' => 2
        ]);

    return back()->with(
        'success',
        'Pengajuan izin berhasil ditolak'
    );
}

public function storeApproval(Request $request)
{
    DB::table('izin')
        ->where('id', $request->id_izin)
        ->update([
            'approval_status' => $request->approval_status
        ]);

    return redirect('/approval_izin')
            ->with(
                'success',
                'Approval berhasil disimpan'
            );
}
 }