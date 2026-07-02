@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">
        Form Izin
    </div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="section mt-3">

    <!-- CARD DOWNLOAD -->
    <a href="{{ asset('form/Form_Izin.pdf') }}"
       download
       style="text-decoration:none;color:inherit;">

        <div class="card shadow-sm border-0 rounded-4 mb-3">
            <div class="card-body">

                <div class="d-flex align-items-center">

                    <div style="
                        width:65px;
                        height:65px;
                        background:#e8f1ff;
                        border-radius:18px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin-right:15px;">

                        <ion-icon
                            name="cloud-download-outline"
                            style="
                                font-size:38px;
                                color:#0d6efd;">
                        </ion-icon>

                    </div>

                    <div>
                        <div style="font-size:16px;color:#000;">
                            Unduh Pengajuan Izin
                        </div>

                        <small class="text-muted">
                            Silakan unduh formulir sebelum mengajukan izin.
                        </small>
                    </div>

                </div>

            </div>
        </div>

    </a>

    <!-- TOMBOL AJUKAN -->
    <a href="/izin/create"
       class="btn btn-success btn-block mb-3">

        <ion-icon name="add-circle-outline"></ion-icon>
        Ajukan Izin

    </a>

   <!-- RIWAYAT IZIN -->
@forelse($izin as $d)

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
                        name="document-outline"
                        style="
                            font-size:38px;
                            color:#fa0019;
                        ">
                    </ion-icon>
                </div>

                <!-- INFORMASI IZIN -->
                <div style="flex:1;">

                    <div style="
                        font-size:14px;
                        color:#444;
                        font-weight:bold;
                        line-height:18px;
                    ">
                        {{ date('d-m-Y',strtotime($d->tgl_izin_dari)) }}

                        (
                        @if($d->status == 'i')
                            Izin
                        @elseif($d->status == 's')
                            Sakit
                        @else
                            Cuti
                        @endif
                        )
                    </div>

                    <div style="
                        font-size:12px;
                        color:#555;
                        line-height:16px;
                    ">
                        {{ date('d-m-Y',strtotime($d->tgl_izin_dari)) }}
                        -
                        {{ date('d-m-Y',strtotime($d->tgl_izin_sampai)) }}
                    </div>

                    <div style="
                        font-size:11px;
                        color:#666;
                        line-height:15px;
                    ">
                        {{ $d->keterangan }}
                    </div>

                </div>

            </div>

            <!-- KANAN -->
            <div class="text-center"
                 style="min-width:65px;">

                @if(isset($d->approval_status))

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

                    @elseif($d->approval_status == 2)

                        <span class="badge badge-danger"
                              style="
                                font-size:9px;
                                padding:4px 8px;
                              ">
                            Ditolak
                        </span>

                    @endif

                @else

                    <span class="badge badge-warning"
                          style="
                            font-size:9px;
                            padding:4px 8px;
                          ">
                        Menunggu
                    </span>

                @endif

                <div style="
                    margin-top:4px;
                    font-size:11px;
                    color:#666;
                    font-weight:bold;
                ">
                    {{ $d->jumlah_hari }}
                </div>

            </div>

        </div>

    </div>
</div>

@empty

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body text-center text-muted py-4">

        <ion-icon
            name="document-text-outline"
            style="
                font-size:45px;
                color:#999;
            ">
        </ion-icon>

        <p class="mt-2 mb-0" style="font-size:13px;">
            Belum ada pengajuan izin
        </p>

    </div>
</div>

@endforelse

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