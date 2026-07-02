@extends('layouts.admin.tabler')

@section('content')

<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Monitoring Presensi
            </h1>
        </div>
    </div>
</div>

<div class="page-body">
<div class="container-xl">

    {{-- Alert --}}
    <div class="row">
        <div class="col-12">

            @if(Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                    <strong>✓ Sukses!</strong>
                    {{ Session::get('success') }}
                </div>
            @endif

            @if(Session::get('warning'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                    <strong>✖ Gagal!</strong>
                    {{ Session::get('warning') }}
                </div>
            @endif

        </div>
    </div>

    <style>
        .col-5-custom{
            flex:0 0 20%;
            max-width:20%;
        }

        @media(max-width:768px){
            .col-5-custom{
                flex:0 0 100%;
                max-width:100%;
                margin-bottom:10px;
            }
        }
    </style>

    {{-- FILTER --}}
    <div class="card mb-3">
        <div class="card-body">

            <form action="{{ url('/monitoring_presensi') }}"
                  method="GET">

                <div class="row">

                    {{-- Karyawan --}}
                    <div class="col-5-custom">
                        <div class="form-group">

                            <select name="nik"
                                    id="nik"
                                    class="form-select">

                                <option value="">
                                    Semua Karyawan
                                </option>

                                @foreach($karyawan as $k)

                                    <option value="{{ $k->nik }}"
    {{ $nik == $k->nik ? 'selected' : '' }}>
    {{ $k->nama_lengkap }}
</option>

                                @endforeach

                            </select>

                        </div>
                    </div>

                    {{-- Bulan --}}
<div class="col-5-custom">
    <div class="form-group">

        <select name="bulan"
                id="bulan"
                class="form-select">

            <option value="">
                Pilih Bulan
            </option>

            <option value="01" {{ $bulan == '01' ? 'selected' : '' }}>Januari</option>
            <option value="02" {{ $bulan == '02' ? 'selected' : '' }}>Februari</option>
            <option value="03" {{ $bulan == '03' ? 'selected' : '' }}>Maret</option>
            <option value="04" {{ $bulan == '04' ? 'selected' : '' }}>April</option>
            <option value="05" {{ $bulan == '05' ? 'selected' : '' }}>Mei</option>
            <option value="06" {{ $bulan == '06' ? 'selected' : '' }}>Juni</option>
            <option value="07" {{ $bulan == '07' ? 'selected' : '' }}>Juli</option>
            <option value="08" {{ $bulan == '08' ? 'selected' : '' }}>Agustus</option>
            <option value="09" {{ $bulan == '09' ? 'selected' : '' }}>September</option>
            <option value="10" {{ $bulan == '10' ? 'selected' : '' }}>Oktober</option>
            <option value="11" {{ $bulan == '11' ? 'selected' : '' }}>November</option>
            <option value="12" {{ $bulan == '12' ? 'selected' : '' }}>Desember</option>

        </select>

    </div>
</div>

                    {{-- Tahun --}}
                    <div class="col-5-custom">
                        <div class="form-group">

                            <select name="tahun"
                                    id="tahun"
                                    class="form-select">

                                <option value="">
                                    Pilih Tahun
                                </option>

                                @for($i=2026;$i<=2126;$i++)

                                    <option value="{{ $i }}"
    {{ $tahun == $i ? 'selected' : '' }}>

                                        {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>
                    </div>

                    {{-- Cari --}}
                    <div class="col-5-custom">
                        <button type="submit"
                                class="btn btn-primary w-100">

                            Cari

                        </button>
                    </div>

                    {{-- Export PDF --}}
                    <div class="col-5-custom">

    <button type="button"
            class="btn btn-danger w-100"
            onclick="exportPdf()">

        Export PDF

    </button>

</div>
                </div>

            </form>

        </div>
    </div>

    {{-- TABEL --}}
    <div class="card">
        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="bg-dark text-white text-center">

                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Jam Masuk</th>
                        <th>Foto Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Foto Pulang</th>
                        <th>Status</th>
                        <th>Lembur (Jam)</th>
                        <th></th>
                    </tr>

                </thead>

                <tbody>

                @forelse($presensi as $d)

                    <tr>

                         <td>
                        {{ ($presensi->currentPage() - 1) * $presensi->perPage() + $loop->iteration }}
                    </td>

                        <td>{{ $d->nik }}</td>

                        <td>{{ $d->nama_lengkap }}</td>

                        <td>{{ $d->jabatan }}</td>

                        <td class="text-center">
                            {{ $d->jam_in ?? '-' }}
                        </td>

                        <td class="text-center">

                            @if($d->foto_in)

                                <img src="{{ asset('storage/uploads/absensi/'.$d->foto_in) }}"
                                     width="45"
                                     height="45"
                                     style="object-fit:cover;border-radius:5px;">

                            @else
                                -
                            @endif

                        </td>

                        <td class="text-center">
                            {{ $d->jam_out ?? 'Belum Absen' }}
                        </td>

                        <td class="text-center">

                            @if($d->foto_out)

                                <img src="{{ asset('storage/uploads/absensi/'.$d->foto_out) }}"
                                     width="45"
                                     height="45"
                                     style="object-fit:cover;border-radius:5px;">

                            @else
                                -
                            @endif

                        </td>

                        <td class="text-center">

                            @if($d->keterangan_in == 'Terlambat')

                                <span class="badge bg-danger text-white">
                                    Terlambat
                                </span>

                            @else

                                <span class="badge bg-success text-white">
                                    Tepat Waktu
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            {{ $d->jumlah_jam ?? 0 }}

                        </td>
                        <td>
                            <a href="#" class="btn btn-primary tampilkanpeta" id="{{ $d->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 18.5l-3 -1.5l-6 3v-13l6 -3l6 3l6 -3v7" />
                                <path d="M9 4v13" />
                                <path d="M15 7v5" />
                                <path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879" />
                                <path d="M19 18v.01" />
                            </svg>
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>

                        <td colspan="10"
                            class="text-center text-danger">

                            Data tidak ditemukan

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
         <!-- Pagination -->
    <div class="card-footer d-flex justify-content-center">
        {{ $presensi->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>

    </div>

</div>
</div>
<div class="modal fade"
     id="modal-tampilkanpeta"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Lokasi E-Absensi User</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body" id="loadmap">
            </div>

        </div>
    </div>
</div>
@push('myscript')
<script>
$(document).ready(function(){

    $('.tampilkanpeta').click(function(e){

        e.preventDefault();

        let id = $(this).attr('id');

        $.ajax({
            type: 'POST',
            url: "{{ url('/tampilkanpeta') }}",
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },
            success: function(respond){

                $('#loadmap').html(respond);

                const modal = new bootstrap.Modal(
                    document.getElementById('modal-tampilkanpeta')
                );

                modal.show();

                // Perbaiki ukuran leaflet setelah modal tampil
                $('#modal-tampilkanpeta').on(
                    'shown.bs.modal',
                    function () {
                        if(window.map){
                            map.invalidateSize();
                        }
                    }
                );
            },
            error: function(xhr){
                console.log("STATUS :", xhr.status);
                console.log(xhr.responseText);

                alert("Error : " + xhr.status);
            }
        });

    });

});

function exportPdf()
{
    let nik = document.getElementById('nik').value;
    let bulan = document.getElementById('bulan').value;
    let tahun = document.getElementById('tahun').value;

    let url =
        "{{ route('exportpdf.monitoring') }}" +
        "?nik=" + nik +
        "&bulan=" + bulan +
        "&tahun=" + tahun;

    window.open(url, '_blank');
}
</script>
@endpush

@endsection
