<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PresensiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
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
    ->where(
        'karyawan.nik',
        Auth::guard('karyawan')->user()->nik
    )
    ->first();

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
            'dashboard.dashboard',
            compact(
                'karyawan',
                'presensihariini',
                'historibulanini'
            )
        );
    }
     public function calendar()
    {
        return view('presensi.calendar');
    }
    
    public function izin()
{
    $nik = Auth::guard('karyawan')->user()->nik;

    $izin = DB::table('izin')
        ->where('nik', $nik)
        ->orderBy('tgl_izin_dari', 'desc')
        ->get();

    return view('presensi.izin', compact('izin'));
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

    $karyawan = DB::table('karyawan')
        ->where('nik', $nik)
        ->first();

    $cabang = DB::table('cabang')
        ->where('kode_cabang', $karyawan->kode_cabang)
        ->first();

    $lokasi = explode(',', $cabang->lokasi_kantor);

    $kantor_lat = $lokasi[0];
    $kantor_long = $lokasi[1];

    $radiuskantor = $cabang->radius;

    return view(
        'presensi.create',
        compact(
            'cek',
            'kantor_lat',
            'kantor_long',
            'radiuskantor'
        )
    );
}
    public function store(Request $request)
{
    $nik = Auth::guard('karyawan')->user()->nik;

$tgl_presensi = date('Y-m-d');
$jam = date('H:i:s');

$hari = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu'
];

$hariini = $hari[date('l')];

$konfigurasi = DB::table('konfigurasi_jam_kerja')
    ->where('nik', $nik)
    ->where('hari', $hariini)
    ->first();

if (!$konfigurasi) {
    return "error|Jam kerja hari ini belum diatur oleh administrator";
}

$jamkerja = DB::table('jam_kerja')
    ->where('kode_jam_kerja', $konfigurasi->kode_jam_kerja)
    ->first();
    
    if (!$jamkerja) {
    return "error|Data jam kerja tidak ditemukan";
}
if ($jamkerja->kode_jam_kerja == 'REGMIG') {
    return "error|Hari ini adalah hari libur";
}
$cek = DB::table('presensi')
    ->where('nik', $nik)
    ->where('tgl_presensi', $tgl_presensi)
    ->count();


   // Validasi jam masuk
if ($cek == 0 && $jam < $jamkerja->awal_jam_masuk) {
    return "error|Absen masuk dibuka jam ".$jamkerja->awal_jam_masuk;
}

// Validasi jam pulang
if ($cek > 0 && $jam < $jamkerja->jam_pulang) {
    return "error|Absen pulang dibuka jam ".$jamkerja->jam_pulang;
}




    $image  = $request->image;
    $lokasi = $request->lokasi;

    $lokasiuser = explode(",", $lokasi);

$latitude_user = $lokasiuser[0];
$longitude_user = $lokasiuser[1];

$karyawan = DB::table('karyawan')
    ->where('nik', $nik)
    ->first();

$cabang = DB::table('cabang')
    ->where('kode_cabang', $karyawan->kode_cabang)
    ->first();

$lokasikantor = explode(',', $cabang->lokasi_kantor);

$latitude_kantor = $lokasikantor[0];
$longitude_kantor = $lokasikantor[1];

$radiuskantor = $cabang->radius;

$theta = $longitude_kantor - $longitude_user;

$dist = sin(deg2rad($latitude_kantor)) *
        sin(deg2rad($latitude_user)) +
        cos(deg2rad($latitude_kantor)) *
        cos(deg2rad($latitude_user)) *
        cos(deg2rad($theta));

$dist = acos($dist);
$dist = rad2deg($dist);

$miles = $dist * 60 * 1.1515;
$jarak = round($miles * 1609.344);

if ($jarak > $radiuskantor) {
    return "error|Maaf Anda berada di luar radius kantor.
    <br>Jarak Anda : ".$jarak." meter
    <br>Radius kantor : ".$radiuskantor." meter";
}

    $folderPath = public_path('storage/uploads/absensi/');

    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    // Tentukan nama file
    if ($cek > 0) {
        $fileName = $nik . '-' . $tgl_presensi . '-out.jpg';
    } else {
        $fileName = $nik . '-' . $tgl_presensi . '-in.jpg';
    }

    // Validasi foto
    $image_parts = explode(";base64,", $image);

    if (count($image_parts) < 2) {
        return "error|Foto tidak valid";
    }

    $image_base64 = base64_decode($image_parts[1]);

    file_put_contents(
        $folderPath . $fileName,
        $image_base64
    );

    /*
    |--------------------------------------------------------------------------
    | ABSEN PULANG
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | ABSEN MASUK
    |--------------------------------------------------------------------------
    */

    $keterangan = "Tepat Waktu";

    if ($jam > $jamkerja->akhir_jam_masuk) {
        $keterangan = "Terlambat";
    }

    DB::table('presensi')->insert([
        'nik'            => $nik,
        'tgl_presensi'   => $tgl_presensi,
        'jam_in'         => $jam,
        'foto_in'        => $fileName,
        'lokasi_in'      => $lokasi,
        'keterangan_in'  => $keterangan
    ]);

    return "success|Absen masuk berhasil";
}


   /*
    |--------------------------------------------------------------------------
    | AJUKAN IZIN
    |--------------------------------------------------------------------------
    */
public function createIzin()
{
    return view('izin.create');
}


public function storeIzin(Request $request)
{
    $request->validate([
        'status'           => 'required',
        'tgl_izin_dari'    => 'required',
        'tgl_izin_sampai'  => 'required',
        'keterangan'       => 'required',
    ],[
        'status.required'           => 'Jenis pengajuan wajib dipilih',
        'tgl_izin_dari.required'    => 'Tanggal mulai wajib diisi',
        'tgl_izin_sampai.required'  => 'Tanggal sampai wajib diisi',
        'keterangan.required'       => 'Keterangan wajib dipilih',
    ]);

    DB::table('izin')->insert([
        'nik'              => Auth::guard('karyawan')->user()->nik,
        'tgl_izin_dari'    => $request->tgl_izin_dari,
        'tgl_izin_sampai'  => $request->tgl_izin_sampai,
        'jumlah_hari'      => $request->jumlah_hari,
        'status'           => $request->status,
        'keterangan'       => $request->keterangan,
        'approval_status'  => 0 // 0 = Menunggu
    ]);

    return redirect('/izin')->with(
        'success',
        'Pengajuan izin berhasil dikirim'
    );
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

    // Data karyawan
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
        ->where('karyawan.nik', $nik)
        ->first();


    // Riwayat presensi + izin + lembur
    $historibulanini = DB::table('presensi')
        ->leftJoin('lembur', function ($join) {
            $join->on('presensi.nik', '=', 'lembur.nik')
                 ->on(
                     'presensi.tgl_presensi',
                     '=',
                     'lembur.tanggal_lembur'
                 );
        })
        ->leftJoin('izin', function ($join) {
            $join->on('presensi.nik', '=', 'izin.nik')
                 ->whereRaw(
                    'presensi.tgl_presensi
                    BETWEEN izin.tgl_izin_dari
                    AND izin.tgl_izin_sampai'
                 );
        })
        ->select(
            'presensi.*',
            'izin.status as status_izin',
            'izin.keterangan as keterangan_izin',
            'lembur.jumlah_jam'
        )
        ->where('presensi.nik', $nik)
        ->whereMonth('presensi.tgl_presensi', $bulan)
        ->whereYear('presensi.tgl_presensi', $tahun)
        ->orderBy('presensi.tgl_presensi', 'desc')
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
        'laporan-absensi-' .
        $bulan .
        '-' .
        $tahun .
        '.pdf'
    );
}
/*
|--------------------------------------------------------------------------
| LEMBUR
|--------------------------------------------------------------------------
*/

public function lembur()
{
    $nik = Auth::guard('karyawan')->user()->nik;

    $lembur = DB::table('lembur')
        ->where('nik', $nik)
        ->orderBy('tanggal_lembur', 'desc')
        ->get();

    return view(
        'presensi.lembur',
        compact('lembur')
    );
}

public function createLembur()
{
    return view('lembur.create');
}

public function storeLembur(Request $request)
{
    $request->validate([
        'tanggal_lembur' => 'required',
        'jam_mulai'      => 'required',
        'jam_selesai'    => 'required',
        'pekerjaan'      => 'required'
    ],[
        'tanggal_lembur.required' => 'Tanggal lembur wajib diisi',
        'jam_mulai.required'      => 'Jam mulai wajib diisi',
        'jam_selesai.required'    => 'Jam selesai wajib diisi',
        'pekerjaan.required'      => 'Pekerjaan lembur wajib diisi'
    ]);

    // Validasi jam selesai
    if($request->jam_selesai <= $request->jam_mulai){
        return redirect()->back()
            ->withInput()
            ->with('warning',
                'Jam selesai harus lebih besar dari jam mulai');
    }

    $mulai   = Carbon::parse($request->jam_mulai);
    $selesai = Carbon::parse($request->jam_selesai);

    $jumlah_jam = $selesai->diffInMinutes($mulai) / 60;

    // Minimal 2 jam lembur
    if($jumlah_jam < 2){
        return redirect()->back()
            ->withInput()
            ->with('warning',
                'Minimal pengajuan lembur adalah 2 jam');
    }
    if($request->tanggal_lembur < date('Y-m-d')){
    return redirect()->back()
        ->with('error', 'Tanggal tidak boleh kurang dari hari ini');
}

    DB::table('lembur')->insert([
        'nik'             => Auth::guard('karyawan')->user()->nik,
        'tanggal_lembur'  => $request->tanggal_lembur,
        'jam_mulai'       => $request->jam_mulai,
        'jam_selesai'     => $request->jam_selesai,
        'jumlah_jam'      => $jumlah_jam,
        'pekerjaan'       => $request->pekerjaan,
        'approval_status' => 0,
        'approved_by'     => null,
        'approved_at'     => null
    ]);

    return redirect('/lembur')
        ->with(
            'success',
            'Pengajuan lembur berhasil dikirim'
        );
}

public function approveLembur($id)
{
    DB::table('lembur')
        ->where('id', $id)
        ->update([
            'approval_status' => 1,
            'approved_by'     => Auth::user()->name,
            'approved_at'     => now()
        ]);

    return redirect()->back()
        ->with(
            'success',
            'Lembur berhasil disetujui'
        );
}

public function rejectLembur($id)
{
    DB::table('lembur')
        ->where('id', $id)
        ->update([
            'approval_status' => 2,
            'approved_by'     => Auth::user()->name,
            'approved_at'     => now()
        ]);

    return redirect()->back()
        ->with(
            'success',
            'Lembur berhasil ditolak'
        );
}
}