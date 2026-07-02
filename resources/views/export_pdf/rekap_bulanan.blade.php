<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:10px;
}

table{
    border-collapse: collapse;
}

th,td{
    border:1px solid #000;
    padding:3px;
    text-align:center;
    vertical-align:middle;
}

.jam-terlambat{
    color:red;
    font-weight:bold;
}

</style>

</head>

<body>

<h3 style="text-align:center">
    REKAP ABSENSI BULAN
    {{ DateTime::createFromFormat('!m',$bulan)->format('F') }}
    {{ $tahun }}
</h3>

@php
    $jumlahHari = cal_days_in_month(
        CAL_GREGORIAN,
        $bulan,
        $tahun
    );
@endphp

<table width="100%">

    <tr>
        <th rowspan="2">NIK</th>
        <th rowspan="2">Nama Karyawan</th>

        <th colspan="{{ $jumlahHari }}">
            Tanggal
        </th>

        <th rowspan="2">TH</th>
        <th rowspan="2">TT</th>
    </tr>

    <tr>

        @for($i=1;$i<=$jumlahHari;$i++)
            <th>{{ $i }}</th>
        @endfor

    </tr>

    @foreach($karyawan as $k)

        @php
            $th = 0;
            $tt = 0;
        @endphp

        <tr>

            <td>
                {{ $k->nik }}
            </td>

            <td style="text-align:left">
                {{ $k->nama_lengkap }}
            </td>

            @for($i=1;$i<=$jumlahHari;$i++)

                @php

                    $tgl = $tahun.'-'.$bulan.'-'.sprintf('%02d',$i);

                    $presensi = DB::table('presensi')
                        ->where('nik',$k->nik)
                        ->whereDate('tgl_presensi',$tgl)
                        ->first();

                    $izin = DB::table('izin')
                        ->where('nik',$k->nik)
                        ->whereRaw(
                            "'".$tgl."' BETWEEN tgl_izin_dari
                             AND tgl_izin_sampai"
                        )
                        ->first();

                    $isi = '';

                    if($izin){

                        if($izin->status == 'i'){
                            $isi = 'I';
                        }
                        elseif($izin->status == 's'){
                            $isi = 'S';
                        }
                        elseif($izin->status == 'c'){
                            $isi = 'C';
                        }

                    }
                    elseif($presensi){

                        if($presensi->jam_in <= '08:00:00'){

                            $isi = '✔';
                            $th++;

                        }else{

                            $isi = $presensi->jam_in;
                            $tt++;

                        }

                    }

                @endphp

                <td>

                    @if(
                        !empty($isi) &&
                        strpos($isi, ':') !== false
                    )

                        <span class="jam-terlambat">
                            {{ $isi }}
                        </span>

                    @else

                        {{ $isi }}

                    @endif

                </td>

            @endfor

            <td>
                {{ $th }}
            </td>

            <td>
                {{ $tt }}
            </td>

        </tr>

    @endforeach

</table>

<br>

<table width="40%">
    <tr>
        <td width="20">✔</td>
        <td>Hadir Tepat Waktu</td>
    </tr>
    <tr>
        <td>I</td>
        <td>Izin</td>
    </tr>
    <tr>
        <td>S</td>
        <td>Sakit</td>
    </tr>
    <tr>
        <td>C</td>
        <td>Cuti</td>
    </tr>
    <tr>
        <td style="color:red">08:30:00</td>
        <td>Terlambat</td>
    </tr>
</table>

</body>
</html>