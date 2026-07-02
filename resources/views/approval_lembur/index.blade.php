@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Approval Lembur Karyawan
            </h1>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                   <div class="row">
    <div class="col-md-6">
        @if(Session::get('success'))
        <div class="alert alert-success text-white bg-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <strong>✓ Sukses!</strong> {{ Session::get('success') }}
        </div>
        @endif

       @if(Session::get('warning'))
<div class="alert alert-danger text-white bg-danger d-inline-block alert-dismissible fade show">
    <button type="button" class="btn-close btn-close-white"
            data-bs-dismiss="alert"></button>

    <strong>✖ Gagal!</strong>
    {{ Session::get('warning') }}
</div>
@endif
    </div>
</div>
<div class="row mt-2">
    <div class="col-12">

        <form action="/approval_lembur" method="POST">
    @csrf

    <div class="row">

        <div class="col-4">
            <div class="form-group">
                <input type="text"
                       name="nama_karyawan"
                       id="nama_karyawan"
                       class="form-control"
                       placeholder="Nama Karyawan"
                       value="{{ old('nama_karyawan') }}">
            </div>
        </div>

                <div class="col-3">
    <div class="form-group">
        <select name="bulan" id="bulan" class="form-select">
            <option value="">Pilih Bulan</option>

            <option value="01" {{ Request('bulan') == '01' ? 'selected' : '' }}>Januari</option>
            <option value="02" {{ Request('bulan') == '02' ? 'selected' : '' }}>Februari</option>
            <option value="03" {{ Request('bulan') == '03' ? 'selected' : '' }}>Maret</option>
            <option value="04" {{ Request('bulan') == '04' ? 'selected' : '' }}>April</option>
            <option value="05" {{ Request('bulan') == '05' ? 'selected' : '' }}>Mei</option>
            <option value="06" {{ Request('bulan') == '06' ? 'selected' : '' }}>Juni</option>
            <option value="07" {{ Request('bulan') == '07' ? 'selected' : '' }}>Juli</option>
            <option value="08" {{ Request('bulan') == '08' ? 'selected' : '' }}>Agustus</option>
            <option value="09" {{ Request('bulan') == '09' ? 'selected' : '' }}>September</option>
            <option value="10" {{ Request('bulan') == '10' ? 'selected' : '' }}>Oktober</option>
            <option value="11" {{ Request('bulan') == '11' ? 'selected' : '' }}>November</option>
            <option value="12" {{ Request('bulan') == '12' ? 'selected' : '' }}>Desember</option>
        </select>
    </div>
</div>

                <div class="col-3">
    <div class="form-group">
        <select name="tahun" id="tahun" class="form-select">
            <option value="">Pilih Tahun</option>

            @for($i = date('Y'); $i <= date('Y') + 100; $i++)
                <option value="{{ $i }}"
                    {{ Request('tahun') == $i ? 'selected' : '' }}>
                    {{ $i }}
                </option>
            @endfor

        </select>
    </div>
</div>

                <div class="col-2">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary w-100">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="24"
                                 height="24"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 class="icon icon-tabler icon-tabler-search">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                                <path d="M21 21l-6 -6"/>
                            </svg>
                            Cari
                        </button>
                    </div>
                </div>

            </div>

        </form>

    </div>
</div>
<div class="card">
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="bg-dark text-white">
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th>Tgl Lembur</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Jml Jam</th>
                    <th>Status Approve</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            

<tbody>
   @forelse($lembur as $d)

<tr>
    <td>{{ $loop->iteration }}</td>

    <td>{{ $d->nik }}</td>

    <td>{{ $d->nama_lengkap }}</td>

    <td>{{ $d->jabatan }}</td>

    <td>
        {{ date('d-m-Y', strtotime($d->tanggal_lembur)) }}
    </td>

    <td>{{ $d->jam_mulai }}</td>

    <td>{{ $d->jam_selesai }}</td>

    <td>{{ $d->jumlah_jam }} jam</td>

    <td class="text-center">

        @if($d->approval_status == 0)
            <span class="btn btn-warning btn-sm text-white">
                Menunggu
            </span>

        @elseif($d->approval_status == 1)
            <span class="btn btn-success btn-sm text-white">
                Disetujui
            </span>

        @elseif($d->approval_status == 2)
            <span class="btn btn-danger btn-sm text-white">
                Ditolak
            </span>

        @endif

    </td>

    <td class="text-center">

        <a href="#"
           class="btn btn-primary btn-sm edit"
           data-id="{{ $d->id }}"
           data-bs-toggle="modal"
           data-bs-target="#modalApproval">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18"
                 height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path stroke="none"
                      d="M0 0h24v24H0z"
                      fill="none"/>

                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415"/>
                <path d="M16 5l3 3"/>
            </svg>

        </a>

    </td>

</tr>

@empty

<tr>
    <td colspan="10" class="text-center text-danger">
        Data lembur tidak ditemukan
    </td>
</tr>

@endforelse

</tbody>
</table>
</div>
</div>

<!-- Modal Approval -->
<div class="modal fade" id="modalApproval" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="/approval_lembur/store" method="POST">
                @csrf

                <input type="hidden"
                       name="id"
                       id="id_lembur">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Approval Lembur
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <label>Status Approval</label>

                    <select name="approval_status"
                            class="form-select">

                        <option value="1">
                            Disetujui
                        </option>

                        <option value="2">
                            Ditolak
                        </option>

                    </select>

                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@push('myscript')

<script>

$(function(){

    $('.edit').click(function(){

        let id = $(this).data('id');

        $('#id_lembur').val(id);

    });

});

</script>

@endpush
@endsection