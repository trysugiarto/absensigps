@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">

    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">
        Laporan
    </div>

    <div class="right"></div>

</div>
@endsection

@section('content')

<style>

.history-scroll table{
    margin-bottom:0;
    font-size:14px;
}

.history-scroll table th,
.history-scroll table td{
    padding:3px !important;
    line-height:1 !important;
    vertical-align:middle;
}

.history-scroll tbody tr{
    height:32px !important;
}

.history-scroll .table{
    margin-bottom:0;
}

.history-scroll .table td{
    padding-top:2px !important;
    padding-bottom:2px !important;
}

</style>

<div class="section mt-2">

    <div class="card">

        <div class="card-body">

            <h3 class="mb-3">
                Laporan Absensi
            </h3>

            @php
                $bulanIndonesia = [
                    '01' => 'Januari',
                    '02' => 'Februari',
                    '03' => 'Maret',
                    '04' => 'April',
                    '05' => 'Mei',
                    '06' => 'Juni',
                    '07' => 'Juli',
                    '08' => 'Agustus',
                    '09' => 'September',
                    '10' => 'Oktober',
                    '11' => 'November',
                    '12' => 'Desember'
                ];
            @endphp

            <!-- FILTER -->
            <form method="GET"
                  action="{{ url('/laporan') }}"
                  id="formLaporan">

                <div class="row">

                    <!-- BULAN -->
                    <div class="col-6">

                        <select name="bulan"
                                class="form-control"
                                onchange="document.getElementById('formLaporan').submit()">

                            @foreach($bulanIndonesia as $key => $value)

                                <option value="{{ $key }}"
                                    {{ request('bulan', date('m')) == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- TAHUN -->
                    <div class="col-6">

                        <select name="tahun"
                                class="form-control"
                                onchange="document.getElementById('formLaporan').submit()">

                            @for($y = 2026; $y <= 2126; $y++)

                                <option value="{{ $y }}"
                                    {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>

                            @endfor

                        </select>

                    </div>

                </div>

            </form>

            <!-- EXPORT PDF -->
            <a href="javascript:void(0)"
               onclick="cekExportPDF('{{ url('/laporan/exportpdf?bulan='.request('bulan', date('m')).'&tahun='.request('tahun', date('Y'))) }}')"
               class="btn btn-danger btn-block mb-2 mt-2">

                <ion-icon name="download-outline"></ion-icon>

                Export PDF

            </a>

            <!-- HISTORY -->
            <div class="history-scroll">

                <table class="table table-bordered text-center">

                    <thead>

                        <tr>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($historibulanini as $d)

                            <tr>

                                <td>
                                    {{ date('d-m-Y', strtotime($d->tgl_presensi)) }}
                                </td>

                                <td>
                                    {{ $d->jam_in ?? '-' }}
                                </td>

                                <td>
                                    {{ $d->jam_out ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-danger">
                                    Data tidak ditemukan
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@push('myscript')

<script>

function cekExportPDF(url)
{
    @if($historibulanini->count() == 0)

        Swal.fire({
            icon: 'error',
            title: 'Data tidak ditemukan',
            text: 'Tidak ada data absensi pada bulan dan tahun yang dipilih.',
            confirmButtonColor: '#dc3545'
        });

    @else

        Swal.fire({
            title: 'Sedang membuat PDF...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        setTimeout(function(){

            window.open(url,'_blank');

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Export PDF berhasil',
                confirmButtonColor: '#6C5CE7'
            });

        },1000);

    @endif
}

</script>

@endpush