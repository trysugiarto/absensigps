@extends('layouts.absensi')

@section('content')

<style>
html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #e3e4e4;
            font-family: Arial, sans-serif;
        }
.dashboard{
   margin-top:-40px;
}

/* =========================
   PROFILE
========================= */

.profile-card {
           
            margin: 15px;
            padding: 15px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            
        }

.profile-img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:15px;
}

.profile-info{
    margin-left:15px;
}

.profile-info h4{
    margin:0;
    font-size:22px;
    font-weight:700;
    color:#111827;
}

.profile-info small{
    color:#6b7280;
    display:block;
    font-size:16px;
    font-weight:400;
}

/* =========================
   CLOCK
========================= */

.clock-card {
            background: #ffffff;
            margin: 15px;
            padding: 20px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
        }

.tanggal{
    font-size:18px;
    color:#6b7280;
    margin-bottom:11px;   /* jarak ke jam */
    font-weight:500;
}

.jam{
    font-size:60px;
    font-weight:700;
    color:#34B015;
    line-height:1;
    margin-bottom:12px;   /* jarak ke jadwal */
}

.jadwal{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    font-size:18px;
    font-weight:700;
    color:#111827;
}

.jadwal ion-icon{
    font-size:20px;
    color:#fff;
    background:#2563eb;
    padding:8px;
    border-radius:50%;
}

/* =========================
   CARD ABSENSI
========================= */

.absen-row{
    display:flex;
    gap:10px;
    margin:15px;
}

.absen-card{
    flex:1;
    border-radius:20px;
    padding:15px;
    color:#fff;
    text-decoration:none;
    box-shadow:0 4px 15px rgba(0,0,0,.15);
}

.absen-card.masuk{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.absen-card.pulang{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.absen-content{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
    text-align:left;
    height:100%;
}

.absen-icon{
    font-size:35px;
    margin-right:12px;
}

.absen-text h3{
    margin:0;
    color:#fff;
    font-size:16px;
}

.absen-text p{
    margin:0;
    color:#fff;
    font-size:13px;
}

/* =========================
   FOTO ABSENSI
========================= */

.foto-absen{
    background:#fff;
    margin:15px;
    padding:10px;
    border-radius:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}

.foto-absen img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:15px;
}

/* =========================
   HISTORY
========================= */

.history-title{
    color:#000;
    font-size:14px;
    font-weight:700;
    text-align:center;
    margin:15px 0;
    letter-spacing:0.5px;
}

.history-box {
            background: #ffffff;
            margin: 15px;
            padding: 10px;
            border-radius: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,.10);
        }

.history-left{
    display:flex;
    align-items:center;
    gap:10px;
}

.history-icon{
    width:34px;
    height:34px;
    background:#2563eb;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
}

.history-icon ion-icon{
    font-size:18px;
}

.history-item{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:5px 10px;
    border-bottom:1px solid #e5e5e5;
    margin:0;
    min-height:40px;
}

.history-item:last-child{
    border-bottom:none;
}

.history-date{
    font-size:12px;
    color:#111827;
    font-weight:600;
}

/* ==================================
           BADGE
        ================================== */

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            color: #ffffff;
            font-size: 12px;
        }

        .badge-success {
            background: #22c55e;
        }

        .badge-danger {
            background: #ef4444;
        }

        .badge-warning {
            background: #f59e0b;
        }

        img {
            max-width: 100%;
            height: auto;
        }
        
</style>

<div class="dashboard">

   
<!-- PROFILE -->
<div class="profile-card">

    @php
        $foto = $karyawan->foto;
    @endphp

    @if(!empty($foto))
        <img
            src="{{ url('storage/uploads/karyawan/'.$foto) }}"
            class="profile-img"
            alt="Foto Profil">
    @else
        <img
            src="{{ url('storage/uploads/karyawan/default.png') }}"
            class="profile-img"
            alt="Avatar">
    @endif

    <div class="profile-info">
        <h4>{{ $karyawan->nama_lengkap }}</h4>
        <small>{{ $karyawan->nama_jabatan }}</small>
    </div>

</div>

    <!-- JAM DIGITAL -->
    <style>
.jadwal{
    color:#374151;
    font-size:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-top:10px;
    font-weight:600;
}

.jadwal ion-icon{
    font-size:16px;
    color:#fff;
    background:#2563eb;
    padding:6px;
    border-radius:50%;
}
</style>

<div class="clock-card">

    <div class="tanggal">
        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </div>

    <div id="jamdigital" class="jam">
        00:00:00
    </div>

    <div class="jadwal">
        <ion-icon name="alarm-outline"></ion-icon>
        Jadwal E-Absensi
    </div>

</div>

    <!-- MENU ABSENSI -->
<div class="absen-row">

    {{-- ABSEN MASUK --}}
    <div class="absen-card masuk">

        <div class="absen-content">

            @if($presensihariini && $presensihariini->foto_in)

                <img
                    src="{{ asset('storage/uploads/absensi/'.$presensihariini->foto_in) }}"
                    class="imaged w48">

            @else

                <div class="absen-icon">
                    <ion-icon name="camera-outline"></ion-icon>
                </div>

            @endif

            <div class="absen-text">

                <h3>Masuk</h3>

                <p>
                    {{ $presensihariini ? $presensihariini->jam_in : 'Belum Absen' }}
                </p>

            </div>

        </div>

    </div>

    {{-- ABSEN PULANG --}}
    <div class="absen-card pulang">

        <div class="absen-content">

            @if($presensihariini && $presensihariini->foto_out)

                <img
                    src="{{ asset('storage/uploads/absensi/'.$presensihariini->foto_out) }}"
                    class="imaged w48">

            @else

                <div class="absen-icon">
                    <ion-icon name="camera-outline"></ion-icon>
                </div>

            @endif

            <div class="absen-text">

                <h3>Pulang</h3>

                <p>
                    {{ $presensihariini ? $presensihariini->jam_out : 'Belum Absen' }}
                </p>

            </div>

        </div>

    </div>

</div>

    <!-- HISTORY -->
    
    <div class="history-title">
        History E-Absensi
    </div>

    <div class="history-box">

        @forelse($historibulanini as $d)

            <div class="history-item">

    <div class="history-left">

        <div class="history-icon">
            <ion-icon name="finger-print-outline"></ion-icon>
        </div>

        <div class="history-date">
            {{ date('d-m-Y', strtotime($d->tgl_presensi)) }}
        </div>

    </div>

    <div>

        <span class="badge badge-success">
            {{ $d->jam_in }}
        </span>

        @if($d->jam_out)

            <span class="badge badge-danger">
                {{ $d->jam_out }}
            </span>

        @else

            <span class="badge badge-warning">
                Belum Absen
            </span>

        @endif

    </div>

</div>

        @empty

            <div class="text-center p-3">
                Belum ada data absensi
            </div>

        @endforelse

    </div>

</div>

@endsection

@push('myscript')

<script>

function updateClock()
{
    let now = new Date();

    let h = String(now.getHours()).padStart(2,'0');
    let m = String(now.getMinutes()).padStart(2,'0');
    let s = String(now.getSeconds()).padStart(2,'0');

    document.getElementById('jamdigital').innerHTML =
        h + ':' + m + ':' + s;
}

setInterval(updateClock,1000);
updateClock();

</script>

@endpush