@extends('layouts.admin.tabler')

@section('content')

<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <div class="page-pretitle">
                Overview
            </div>

            <h1 class="page-title fw-bold" style="font-size:36px;">
                Dashboard
            </h1>
        </div>
    </div>
</div>

<div class="row">

    <!-- Karyawan -->
    <div class="col-md-6 col-xl-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-auto">
                        <span class="bg-primary text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-fingerprint"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M18.9 7a8 8 0 0 1 1.1 5v1a6 6 0 0 0 .8 3" /><path d="M8 11a4 4 0 0 1 8 0v1a10 10 0 0 0 2 6" /><path d="M12 11v2a14 14 0 0 0 2.5 8" /><path d="M8 15a18 18 0 0 0 1.8 6" /><path d="M4.9 19a22 22 0 0 1 -.9 -7v-1a8 8 0 0 1 12 -6.95" /></svg>
                        </span>
                    </div>

                    <div class="col">
                        <div class="fw-bold" style="font-size:20px;">
                            {{ $rekappresensi->jmlhadir }}
                        </div>
                        <div class="text-secondary fw-bold"
                         style="font-size:18px;">
                            Karyawan Hadir
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Hadir -->
    <div class="col-md-6 col-xl-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-success text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-license"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M15 21h-9a3 3 0 0 1 -3 -3v-1h10v2a2 2 0 0 0 4 0v-14a2 2 0 1 1 2 2h-2m2 -4h-11a3 3 0 0 0 -3 3v11" /><path d="M9 7l4 0" /><path d="M9 11l4 0" /></svg>
                        </span>
                    </div>

                    <div class="col">
                        <div class="fw-bold" style="font-size:20px;">
                            {{ $karyawanizin }}
                        </div>
                         <div class="text-secondary fw-bold"
                         style="font-size:18px;">
                            Karyawan Izin
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Terlambat -->
    <div class="col-md-6 col-xl-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-auto">
                        <span class="bg-warning text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-report-medical"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2" /><path d="M10 14l4 0" /><path d="M12 12l0 4" /></svg>
                        </span>
                    </div>

                    <div class="col">
                        <div class="fw-bold" style="font-size:20px;">
                             {{ $karyawansakit ?? 0 }}
                        </div>
                        <div class="text-secondary fw-bold"
                         style="font-size:18px;">
                            Karyawan Sakit
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Tidak Absen -->
    <div class="col-md-6 col-xl-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col-auto">
                        <span class="bg-danger text-white avatar">
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-news"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11" /><path d="M8 8l4 0" /><path d="M8 12l4 0" /><path d="M8 16l4 0" /></svg>
                        </span>
                    </div>

                    <div class="col">
                        <div class="fw-bold" style="font-size:20px;">
                            {{ $rekappresensi->jmlterlambat }}
                        </div>
                        <div class="text-secondary fw-bold"
                         style="font-size:18px;">
                            Karyawan Terlambat
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection