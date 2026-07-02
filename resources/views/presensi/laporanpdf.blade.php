<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:11px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.info{
    width:100%;
    margin-bottom:15px;
}

.info td{
    padding:3px;
}

table{
    border-collapse:collapse;
}

.tabel{
    width:100%;
}

.tabel th,
.tabel td{
    border:1px solid #000;
    padding:5px;
    text-align:center;
    font-size:10px;
}

.watermark{
    position:fixed;
    top:35%;
    left:10%;
    width:100%;
    text-align:center;
    opacity:0.08;
    transform:rotate(-35deg);
    font-size:90px;
    color:red;
    font-weight:bold;
}

img{
    border-radius:4px;
}

</style>

</head>

<body>

<div class="watermark">
    E-Absensi
</div>

<h2>LAPORAN E-ABSENSI KARYAWAN</h2>

<table class="info">

    <tr>
        <td width="15%"><b>NIK</b></td>
        <td width="2%">:</td>
        <td width="33%"><b>{{ $karyawan->nik }}</b></td>

        <td width="15%"><b>Jabatan</b></td>
        <td width="2%">:</td>
        <td><b>{{ $karyawan->nama_jabatan ?? '-' }}</b></td>
    </tr>

    <tr>
        <td><b>Nama</b></td>
        <td>:</td>
        <td><b>{{ $karyawan->nama_lengkap }}</b></td>

        <td><b>Bulan</b></td>
        <td>:</td>
        <td>
            <b>
                {{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
                {{ $tahun }}
            </b>
        </td>
    </tr>

</table>

<table class="tabel">

    <thead>
        <tr>
            <th>Hari / Tanggal</th>
            <th>Jam Masuk</th>
            <th>Lokasi Masuk</th>
            <th>Foto Masuk</th>
            <th>Status</th>
            <th>Jam Pulang</th>
            <th>Lokasi Pulang</th>
            <th>Foto Pulang</th>
            <th>Lembur</th>
        </tr>
    </thead>

    <tbody>

@foreach($historibulanini as $d)

@php

$status = 'HADIR';

/*
|--------------------------------------------------------------------------
| PRIORITAS 1 : IZIN / SAKIT / CUTI
|--------------------------------------------------------------------------
*/

if (!empty($d->status_izin)) {

    switch (strtolower($d->status_izin)) {

        case 'i':
        case 'izin':
            $status = 'IZIN';
            break;

        case 's':
        case 'sakit':
            $status = 'SAKIT';
            break;

        case 'c':
        case 'cuti':
            $status = 'CUTI';
            break;

        default:
            $status = strtoupper($d->status_izin);
            break;
    }
}

/*
|--------------------------------------------------------------------------
| PRIORITAS 2 : BELUM ABSEN
|--------------------------------------------------------------------------
*/

elseif (empty($d->jam_in)) {

    $status = 'BELUM ABSEN';
}

/*
|--------------------------------------------------------------------------
| PRIORITAS 3 : TERLAMBAT
|--------------------------------------------------------------------------
*/

elseif (
    !empty($d->keterangan_in) &&
    strtolower($d->keterangan_in) == 'terlambat'
) {

    $status = 'TERLAMBAT';
}

/*
|--------------------------------------------------------------------------
| PRIORITAS 4 : HADIR
|--------------------------------------------------------------------------
*/

else {

    $status = 'HADIR';
}

@endphp

<tr>

    <td>
        {{ \Carbon\Carbon::parse($d->tgl_presensi)
            ->translatedFormat('l, d-m-Y') }}
    </td>

    <td>
        {{ $d->jam_in ?? 'BELUM ABSEN' }}
    </td>

    <td>
        {{ $d->lokasi_in ?? '-' }}
    </td>

    <td>

        @if(
            !empty($d->foto_in) &&
            file_exists(
                public_path(
                    'storage/uploads/absensi/'.$d->foto_in
                )
            )
        )

            <img
                src="{{ public_path('storage/uploads/absensi/'.$d->foto_in) }}"
                width="45"
                height="35">

        @else

            -

        @endif

    </td>

    <td>
        <b>{{ $status }}</b>
    </td>

    <td>
        {{ $d->jam_out ?? 'BELUM ABSEN' }}
    </td>

    <td>
        {{ $d->lokasi_out ?? '-' }}
    </td>

    <td>

        @if(
            !empty($d->foto_out) &&
            file_exists(
                public_path(
                    'storage/uploads/absensi/'.$d->foto_out
                )
            )
        )

            <img
                src="{{ public_path('storage/uploads/absensi/'.$d->foto_out) }}"
                width="45"
                height="35">

        @else

            -

        @endif

    </td>

    <td>
        {{ $d->jumlah_jam ? $d->jumlah_jam.' Jam' : '-' }}
    </td>

</tr>

@endforeach

</tbody>

</table>

</body>
</html>