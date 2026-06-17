@extends('layouts.absensi')

@section('content')

<div class="dashboard">

    <!-- PROFILE -->
    <div class="profile-card">
        <div class="profile-left">
            <img src="{{ asset('storage/uploads/karyawan/' . ($karyawan->foto ?? 'default.png')) }}"
                 class="profile-img"
                 alt="Foto Profil">
        </div>

        <div class="profile-right">
            <h4>{{ $karyawan->nama_lengkap }}</h4>
            <span>{{ $karyawan->jabatan }}</span>
        </div>
    </div>

    <!-- JAM DIGITAL -->
    <div class="clock-card">

        <div class="tanggal">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>

        <div id="jamdigital" class="jam">
            00:00:00
        </div>

        <div class="jadwal">
            Jadwal E-Absensi
        </div>

    </div>

    <!-- MENU ABSENSI -->
    <div class="absen-row">

        <a href="{{ url('/presensi/create') }}" class="btn-masuk">

            <div>
                <ion-icon name="log-in-outline"></ion-icon>
            </div>

            <div>
                <span>Masuk</span>

                @if($presensihariini)
                    <small>
                        {{ $presensihariini->jam_in }}
                    </small>
                @endif

            </div>

        </a>

        <a href="{{ url('/presensi/create') }}" class="btn-pulang">

            <div>
                <ion-icon name="camera-outline"></ion-icon>
            </div>

            <div>
                <span>Pulang</span>

                @if($presensihariini && $presensihariini->jam_out)
                    <small>
                        {{ $presensihariini->jam_out }}
                    </small>
                @endif

            </div>

        </a>

    </div>

    <!-- HISTORY -->
    <div class="history-title">
        History E-Absensi
    </div>

    <div class="history-box">

        @forelse($historibulanini as $d)

            <div class="history-item">

                <div class="history-date">
                    {{ date('d-m-Y', strtotime($d->tgl_presensi)) }}
                </div>

                <div class="history-jam">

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

            <div class="text-center mt-3 mb-3">
                Belum ada data absensi
            </div>

        @endforelse

    </div>

</div>

@endsection


@push('myscript')

<script>

function updateClock() {

    let el = document.getElementById('jamdigital');

    if (el) {

        let now = new Date();

        let h = String(now.getHours()).padStart(2, '0');
        let m = String(now.getMinutes()).padStart(2, '0');
        let s = String(now.getSeconds()).padStart(2, '0');

        el.innerHTML = h + ':' + m + ':' + s;
    }
}

setInterval(updateClock, 1000);

updateClock();

</script>

@endpush