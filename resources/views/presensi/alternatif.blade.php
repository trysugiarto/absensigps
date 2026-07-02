@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">Alternatif</div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<style>
    .menu-card{
        border-radius:20px;
        padding:20px;
        margin-bottom:20px;
        box-shadow:0 4px 12px rgba(0,0,0,.12);
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .menu-left{
        display:flex;
        align-items:center;
    }

    .menu-icon{
        font-size:50px;
        margin-right:15px;
    }

    .menu-title{
        font-size:20px;
        font-weight:700;
        margin-bottom:5px;
        color:#000;
    }

    .menu-subtitle{
        font-size:14px;
        color:#666;
    }

    .menu-arrow{
        font-size:25px;
    }

    .card-izin{
        background:#FFF5CC;
    }

    .card-lembur{
        background:#FFDCDC;
    }

    .card-kalender{
        background:#DDF5D9;
    }
</style>

<div class="container" style="margin-top:40px">

    <!-- FORM IZIN -->
    <a href="/izin" style="text-decoration:none">
        <div class="menu-card card-izin">
            <div class="menu-left">
                <ion-icon name="document-outline" class="menu-icon" style="color:#F4B400"></ion-icon>
                <div>
                    <div class="menu-title">Form Izin</div>
                    <div class="menu-subtitle">
                        Pengajuan izin karyawan
                    </div>
                </div>
            </div>

            <ion-icon name="chevron-forward-outline" class="menu-arrow" style="color:#F4B400"></ion-icon>

        </div>
    </a>

    <!-- LEMBUR -->
    <a href="/lembur" style="text-decoration:none">
        <div class="menu-card card-lembur">
            <div class="menu-left">
                <ion-icon name="alarm-outline" class="menu-icon" style="color:#FF3B30"></ion-icon>
                <div>
                    <div class="menu-title">Form Lembur</div>
                    <div class="menu-subtitle">
                        Pengajuan lembur karyawan
                    </div>
                </div>
            </div>
            <ion-icon name="chevron-forward-outline" class="menu-arrow" style="color:#FF3B30"></ion-icon>
        </div>
    </a>

    <!-- KALENDER -->
    <a href="/calendar" style="text-decoration:none">
        <div class="menu-card card-kalender">
            <div class="menu-left">
                <ion-icon name="calendar-outline" class="menu-icon" style="color:#34A853"></ion-icon>
                <div>
                    <div class="menu-title">Kalender</div>
                    <div class="menu-subtitle">
                        Lihat kalender kegiatan
                    </div>
                </div>
            </div>
            <ion-icon name="chevron-forward-outline" class="menu-arrow" style="color:#34A853"></ion-icon>
        </div>
    </a>
</div>

@endsection