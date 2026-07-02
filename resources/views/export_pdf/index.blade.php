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
    margin-bottom:5px;
}

.periode{
    text-align:center;
    margin-top:0;
    margin-bottom:20px;
    font-size:16px;
}

table{
    border-collapse:collapse;
}

.info{
    width:50%;
    margin-bottom:20px;
}

.info td{
    padding:3px;
    vertical-align:top;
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

.foto-karyawan{
    width:120px;
    height:150px;
    object-fit:cover;
    border:1px solid #000;
}

.foto-absen{
    width:40px;
    height:30px;
    object-fit:cover;
}

</style>

</head>

<body>

<div class="watermark">
    E-ABSENSI
</div>

<h2>
    LAPORAN E-ABSENSI KARYAWAN
</h2>

<p class="periode">
    Periode :
    {{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
    {{ $tahun }}
</p>

<table width="100%" style="margin-bottom:25px;">
    <tr>

        <td width="130" valign="top">
            <img src="{{ public_path('storage/uploads/karyawan/'.$karyawan->foto) }}"
                 width="130"
                 height="160"
                 style="border:1px solid #999;">
        </td>

         <!-- DATA KARYAWAN -->
        <td width="320" valign="top" style="padding-left:5px;">

            <table style="
                width:100%;
                font-family:'Times New Roman';
                font-size:14px;
                line-height:2;
            ">

                <tr>
                    <td width="120">NIK</td>
                    <td width="10">:</td>
                    <td>{{ $karyawan->nik }}</td>
                </tr>

                <tr>
                    <td>Nama Karyawan</td>
                    <td>:</td>
                    <td>{{ $karyawan->nama_lengkap }}</td>
                </tr>

                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{ $karyawan->nama_jabatan }}</td>
                </tr>

                <tr>
                    <td>Departemen</td>
                    <td>:</td>
                    <td>{{ $karyawan->nama_dept }}</td>
                </tr>

                <tr>
                    <td>No HP</td>
                    <td>:</td>
                    <td>{{ $karyawan->no_hp }}</td>
                </tr>

            </table>

        </td>

        <td></td>

    </tr>
</table>

<table class="tabel">

    <thead>

        <tr>
            <th width="5%">No</th>
            <th width="12%">Tanggal</th>
            <th width="10%">Jam Masuk</th>
            <th width="10%">Foto Masuk</th>
            <th width="10%">Jam Pulang</th>
            <th width="10%">Foto Pulang</th>
            <th width="18%">Keterangan</th>
            <th width="10%">Lembur</th>
        </tr>

    </thead>

    <tbody>

    @php
        $no = 1;
    @endphp

    @foreach($historibulanini as $d)

        @php

            $status = 'HADIR';

            if(!empty($d->status_izin)){

                if($d->status_izin == 'i'){
                    $status = 'IZIN';
                }
                elseif($d->status_izin == 's'){
                    $status = 'SAKIT';
                }
                elseif($d->status_izin == 'c'){
                    $status = 'CUTI';
                }

            }
            elseif(empty($d->jam_in)){

                $status = 'BELUM ABSEN';

            }
            elseif(
                !empty($karyawan->akhir_jam_masuk)
                &&
                strtotime($d->jam_in)
                >
                strtotime($karyawan->akhir_jam_masuk)
            ){

                $status = 'TERLAMBAT';

            }

        @endphp

        <tr>

            <td>
                {{ $no++ }}
            </td>

            <td>
                {{ date('d-m-Y',strtotime($d->tgl_presensi)) }}
            </td>

            <td>
                {{ $d->jam_in ?? 'BELUM ABSEN' }}
            </td>

            <td>

                @if(
                    !empty($d->foto_in)
                    &&
                    file_exists(
                        public_path(
                            'storage/uploads/absensi/'.$d->foto_in
                        )
                    )
                )

                    <img
                        src="{{ public_path('storage/uploads/absensi/'.$d->foto_in) }}"
                        class="foto-absen">

                @else

                    -

                @endif

            </td>

            <td>
                {{ $d->jam_out ?? 'BELUM ABSEN' }}
            </td>

            <td>

                @if(
                    !empty($d->foto_out)
                    &&
                    file_exists(
                        public_path(
                            'storage/uploads/absensi/'.$d->foto_out
                        )
                    )
                )

                    <img
                        src="{{ public_path('storage/uploads/absensi/'.$d->foto_out) }}"
                        class="foto-absen">

                @else

                    -

                @endif

            </td>

            <td>
                {{ $status }}
            </td>

            <td>
                {{ !empty($d->jumlah_jam) ? $d->jumlah_jam.' Jam' : '-' }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

</body>
</html>