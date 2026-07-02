@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Data Cabang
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
                    <div class="row">
                        <div class="col-12">
                            <a href="#" class="btn btn-primary" id="btnTambahCabang">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-community"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8" /><path d="M13 7l0 .01" /><path d="M17 7l0 .01" /><path d="M17 11l0 .01" /><path d="M17 15l0 .01" /></svg>
                                Tambah Data</a>

        </div>
       </div>
                    <div class="row mt-2">
                        <div class="col-12">
                    <form action="/cabang" method="GET">
                         <div class="row">
                        <div class="col-10">
                            <div class="form-group">
                                <select name="kode_cabang" class="form-select" id="">
                                    <option value="">Semua Cabang</option>
</select>
                                </div>
                                </div>
                                       <div class="col-2">
                                            <div class="form-group">
                                            <button type="submit" class="btn btn-primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                <path d="M21 21l-6 -6" /></svg>
                                                Cari
                                            </button>
                                            </div>
                                            </div>
                                </div>
</form>
 </div>
  </div>
  <div class="row mt-2">
    <div class="col-12">
<table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Cabang</th>
                        <th>Nama Cabang</th>
                        <th>Lokasi Kantor</th>
                        <th>Radius</th>

                        <th>Aksi</th>
                    </tr>
<tbody>
@foreach ($cabang as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->kode_cabang }}</td>
    <td>{{ $d->nama_cabang }}</td>
    <td>{{ $d->lokasi_kantor }}</td>
    <td>{{ $d->radius }}</td>
    <td>

        <a href="#"
   class="btn btn-primary btn-sm edit"
   data-kode_cabang="{{ $d->kode_cabang }}">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="24"
         height="24"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round"
         class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415"/>
        <path d="M16 5l3 3"/>
    </svg>
</a>
        <form action="/cabang/{{ $d->kode_cabang }}/delete"
              method="POST"
              style="display:inline;">
            @csrf

            <button type="submit"
                    class="btn btn-danger btn-sm delete-confirm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                    class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
            </button>
        </form>

    </td>
</tr>
@endforeach                     

</tbody>
            </table>
            
</div>
        </div>

</div>
</div>
            
</div>
</div>
</div>
</div>
 <div class="modal modal-blur fade" id="modal-inputcabang" tabindex="-1" role="dialog" aria-hidden="true">
                          <div class="modal-dialog modal-3 modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Cabang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form action="/cabang/store" method="POST" id="frmCabang">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                  class="icon icon-tabler icons-tabler-outline icon-tabler-barcode">
                                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                  <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                  <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                  <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                  <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                  <path d="M5 11h1v2h-1l0 -2" />
                                  <path d="M10 11l0 2" />
                                  <path d="M14 11h1v2h-1l0 -2" />
                                  <path d="M19 11l0 2" /></svg>
                                </span>
                                <input type="text" value="" id="kode_cabang" class="form-control" placeholder="Kode Cabang" name="kode_cabang" >
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-community"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8" /><path d="M13 7l0 .01" /><path d="M17 7l0 .01" /><path d="M17 11l0 .01" /><path d="M17 15l0 .01" /></svg>
                                </span>
                                <input type="text" value="" id="nama_cabang" class="form-control" name= "nama_cabang" placeholder="Nama Cabang">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                 class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin">
                                 <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                 <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                 <path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0" /></svg>
                                </span>
                                <input type="text" value="" id="lokasi_kantor" class="form-control" name= "lokasi_kantor" placeholder="Lokasi">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                 class="icon icon-tabler icons-tabler-outline icon-tabler-radar-2">
                                 <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                 <path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                 <path d="M15.51 15.56a5 5 0 1 0 -3.51 1.44" />
                                 <path d="M18.832 17.86a9 9 0 1 0 -6.832 3.14" />
                                 <path d="M12 12v9" /></svg>
                                </span>
                                <input type="text" value="" id="radius" class="form-control" name= "radius" placeholder="Radius">
                                </div>
                                 </div>
                              </div>
                              <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <button class="btn btn-primary w-100">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                                   class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                   <path d="M10 14l11 -11" />
                                                   <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                                                    Simpan</button>
</button>
        </div>      <!-- form-group -->
    </div>          <!-- col-12 -->
</div>              <!-- row mt-2 -->

</form>
</div>              <!-- modal-body -->
</div>              <!-- modal-content -->
</div>              <!-- modal-dialog -->
</div>              <!-- modal -->

<!-- Modal Edit -->
<div class="modal fade" id="modal-editcabang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Cabang</h5>
                <button class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body" id="loadeditform">

            </div>

        </div>
    </div>
</div>
@endsection
@push('myscript')
<script>
$(function () {

    $("#btnTambahCabang").click(function (e) {
        e.preventDefault();

        var modal = new bootstrap.Modal(
            document.getElementById('modal-inputcabang')
        );

        modal.show();
    });

    $(document).on('click', '.edit', function (e) {
    e.preventDefault();

    var kode_cabang = $(this).data('kode_cabang');

    $.ajax({
        type: 'POST',
        url: '/cabang/edit',
        data: {
            _token: '{{ csrf_token() }}',
            kode_cabang: kode_cabang
        },
        success: function (respond) {
            $("#loadeditform").html(respond);

            var modal = new bootstrap.Modal(
                document.getElementById('modal-editcabang')
            );

            modal.show();
        },
        error: function(xhr){
            console.log(xhr.responseText);
        }
    });
});

    $(".delete-confirm").click(function (e) {
        e.preventDefault();

        var form = $(this).closest("form");

        Swal.fire({
            title: "Yakin?",
            text: "Data Cabang Akan Dihapus!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    $("#frmCabang").submit(function () {

        var kode_cabang = $("#kode_cabang").val();
        var nama_cabang = $("#nama_cabang").val();
        var lokasi_kantor = $("#lokasi_kantor").val();
        var radius = $("#radius").val();

        if (kode_cabang == "") {
            Swal.fire('Warning!', 'Kode Cabang Harus Diisi!', 'warning');
            $("#kode_cabang").focus();
            return false;
        }
        if (nama_cabang == "") {
            Swal.fire('Warning!', 'Nama Cabang Harus Diisi!', 'warning');
            $("#nama_cabang").focus();
            return false;
        }
        if (lokasi_kantor == "") {
            Swal.fire('Warning!', 'Lokasi Kantor Harus Diisi!', 'warning');
            $("#lokasi_kantor").focus();
            return false;
        }
        if (radius == "") {
            Swal.fire('Warning!', 'Radius Harus Diisi!', 'warning');
            $("#radius").focus();
            return false;
        }

    });

});
</script>
@endpush