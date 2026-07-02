@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">
        Pengajuan Lembur
    </div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="section mt-2">

    @forelse($lembur as $d)

    <div class="card shadow-sm border-0 rounded-4 mb-1">
        <div class="card-body py-2">

            <div class="d-flex justify-content-between align-items-center">

                <!-- KIRI -->
                <div class="d-flex align-items-center flex-grow-1">

                    <!-- ICON -->
                    <div style="
                        width:45px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin-right:8px;
                    ">
                        <ion-icon
                            name="time-outline"
                            style="
                                font-size:38px;
                                color:#2563eb;
                            ">
                        </ion-icon>
                    </div>

                    <!-- INFORMASI -->
                    <div style="flex:1;">

                        <div style="
                            font-size:14px;
                            color:#444;
                            font-weight:bold;
                            line-height:18px;
                        ">
                            {{ date('d-m-Y', strtotime($d->tanggal_lembur)) }}
                            (Lembur)
                        </div>

                        <div style="
                            font-size:12px;
                            color:#555;
                            line-height:16px;
                        ">
                            {{ substr($d->jam_mulai,0,5) }}
                            -
                            {{ substr($d->jam_selesai,0,5) }}
                        </div>

                        <div style="
                            font-size:11px;
                            color:#666;
                            line-height:15px;
                        ">
                            {{ $d->pekerjaan }}
                        </div>

                    </div>

                </div>

                <!-- KANAN -->
                <div class="text-center"
                     style="min-width:65px;">

                    @if($d->approval_status == 0)

                        <span class="badge badge-warning"
                              style="
                                font-size:9px;
                                padding:4px 8px;
                              ">
                            Menunggu
                        </span>

                    @elseif($d->approval_status == 1)

                        <span class="badge badge-success"
                              style="
                                font-size:9px;
                                padding:4px 8px;
                              ">
                            Disetujui
                        </span>

                    @else

                        <span class="badge badge-danger"
                              style="
                                font-size:9px;
                                padding:4px 8px;
                              ">
                            Ditolak
                        </span>

                    @endif

                    <div style="
                        margin-top:4px;
                        font-size:11px;
                        color:#666;
                        font-weight:bold;
                    ">
                        {{ round($d->jumlah_jam,1) }} Jam
                    </div>

                </div>

            </div>

        </div>
    </div>

    @empty

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body text-center text-muted py-4">

            <ion-icon
                name="time-outline"
                style="
                    font-size:45px;
                    color:#999;
                ">
            </ion-icon>

            <p class="mt-2 mb-0" style="font-size:13px;">
                Belum ada pengajuan lembur
            </p>

        </div>
    </div>

    @endforelse


    <!-- Tombol Ajukan -->
    <a href="{{ url('/lembur/create') }}"
       class="btn btn-success btn-block mt-2 mb-2">

        <ion-icon name="add-circle-outline"></ion-icon>
        Ajukan Lembur

    </a>

</div>

@if(session('success'))
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session("success") }}',
        confirmButtonText: 'OK'
    });
});
</script>
@endif

@endsection