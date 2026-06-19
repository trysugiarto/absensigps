<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Barryvdh\DomPDF\Facade\Pdf;

class PresensiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $karyawan = Auth::guard('karyawan')->user();

        $hariini = date('Y-m-d');

        $presensihariini = DB::table('presensi')
            ->where('nik', $karyawan->nik)
            ->where('tgl_presensi', $hariini)
            ->first();

        $historibulanini = DB::table('presensi')
            ->where('nik', $karyawan->nik)
            ->whereMonth('tgl_presensi', date('m'))
            ->whereYear('tgl_presensi', date('Y'))
            ->orderBy('tgl_presensi', 'desc')
            ->get();

        return view(
            'presensi.dashboard',
            compact(
                'karyawan',
                'presensihariini',
                'historibulanini'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRESENSI
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $hariini = date('Y-m-d');

        $cek = DB::table('presensi')
            ->where('nik', $nik)
            ->where('tgl_presensi', $hariini)
            ->count();

        $radiuskantor = 500;

        return view(
            'presensi.create',
            compact(
                'cek',
                'radiuskantor'
            )
        );
    }

    public function store(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $tgl_presensi = date('Y-m-d');
        $jam = date('H:i:s');

        $image  = $request->image;
        $lokasi = $request->lokasi;

        $folderPath = public_path('storage/uploads/absensi/');

        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $cek = DB::table('presensi')
            ->where('nik', $nik)
            ->where('tgl_presensi', $tgl_presensi)
            ->count();

        if ($cek > 0) {
            $fileName = $nik . '-' . $tgl_presensi . '-out.jpg';
        } else {
            $fileName = $nik . '-' . $tgl_presensi . '-in.jpg';
        }

        $image_parts = explode(";base64,", $image);

        if (count($image_parts) < 2) {
            return "error|Foto tidak valid";
        }

        $image_base64 = base64_decode($image_parts[1]);

$image_resource = imagecreatefromstring($image_base64);

ob_start();
imagejpeg($image_resource, null, 5);
$image_base64 = ob_get_clean();
imagedestroy($image_resource);

file_put_contents(
    $folderPath . $fileName,
    $image_base64
);

        if ($cek > 0) {

            DB::table('presensi')
                ->where('nik', $nik)
                ->where('tgl_presensi', $tgl_presensi)
                ->update([
                    'jam_out'    => $jam,
                    'foto_out'   => $fileName,
                    'lokasi_out' => $lokasi
                ]);

            return "success|Absen pulang berhasil";
        }

        DB::table('presensi')->insert([
            'nik'          => $nik,
            'tgl_presensi' => $tgl_presensi,
            'jam_in'       => $jam,
            'foto_in'      => $fileName,
            'lokasi_in'    => $lokasi
        ]);

        return "success|Absen masuk berhasil";
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PROFILE
    |--------------------------------------------------------------------------
    */

    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $karyawan = DB::table('karyawan')
            ->where('nik', $nik)
            ->first();

        return view(
            'presensi.editprofile',
            compact('karyawan')
        );
    }

    public function updateprofile(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;

        $karyawan = DB::table('karyawan')
            ->where('nik', $nik)
            ->first();

        if ($request->hasFile('foto')) {

            $extension = $request->file('foto')
                ->getClientOriginalExtension();

            $foto = $nik . '.' . $extension;

        } else {

            $foto = $karyawan->foto;
        }

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp'        => $request->no_hp,
            'foto'         => $foto
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('karyawan')
            ->where('nik', $nik)
            ->update($data);

        if ($request->hasFile('foto')) {

            $destination = public_path(
                'storage/uploads/karyawan'
            );

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $request->file('foto')->move(
                $destination,
                $foto
            );
        }

        return Redirect::back()
            ->with([
                'success' => 'Data Berhasil Di Update'
            ]);
    }

    /*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

public function laporan(Request $request)
{
    $nik = Auth::guard('karyawan')->user()->nik;

    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $historibulanini = DB::table('presensi')
        ->where('nik', $nik)
        ->whereMonth('tgl_presensi', $bulan)
        ->whereYear('tgl_presensi', $tahun)
        ->orderBy('tgl_presensi', 'desc')
        ->get();

    return view('presensi.laporan', compact(
        'historibulanini',
        'bulan',
        'tahun'
    ));
}

public function exportpdf(Request $request)
{
    $nik = Auth::guard('karyawan')->user()->nik;

    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $karyawan = DB::table('karyawan')
        ->where('nik', $nik)
        ->first();

    $historibulanini = DB::table('presensi')
        ->where('nik', $nik)
        ->whereMonth('tgl_presensi', $bulan)
        ->whereYear('tgl_presensi', $tahun)
        ->orderBy('tgl_presensi', 'desc')
        ->get();

    $pdf = Pdf::loadView(
        'presensi.laporanpdf',
        compact(
            'historibulanini',
            'bulan',
            'tahun',
            'karyawan'
        )
    );

    $pdf->setPaper('A4', 'portrait');

    return $pdf->download(
        'laporan-absensi-' . $bulan . '-' . $tahun . '.pdf'
    );
}
}