@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Konfigurasi Jam Kerja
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
                            <a href="#" class="btn btn-primary" id="btnTambahJamKerja">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-relation-one-to-one"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M8 10h1v4" /><path d="M15 10h1v4" /><path d="M12 10.5l0 .01" /><path d="M12 13.5l0 .01" /></svg>
                                Tambah Data</a>

        </div>
       </div>
                    <div class="row mt-2">
                        <div class="col-12">
                    <form action="/jam_kerja" method="GET">
                         <div class="row">
                        <div class="col-10">
                            <div class="form-group">
                                <select name="kode_jam_kerja" class="form-select" id="">
                                    <option value="">Semua Jam Kerja</option>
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
                        <th>Kode Jam Kerja</th>
                        <th>Nama Jam Kerja</th>
                        <th>Awal Jam Masuk</th>
                        <th>Jam Masuk</th>
                        <th>Akhir Jam Masuk</th>
                        <th>Jam Pulang</th>

                        <th>Aksi</th>
                    </tr>
<tbody>
@foreach ($jam_kerja as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->kode_jam_kerja }}</td>
    <td>{{ $d->nama_jam_kerja }}</td>
    <td>{{ $d->awal_jam_masuk}}</td>
    <td>{{ $d->jam_masuk}}</td>
    <td>{{ $d->akhir_jam_masuk}}</td>
    <td>{{ $d->jam_pulang }}</td>
    <td>

        <a href="#"
   class="btn btn-primary btn-sm edit"
   data-kode_jam_kerja="{{ $d->kode_jam_kerja }}">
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
        <form action="/jam_kerja/{{ $d->kode_jam_kerja }}/delete"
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
 <div class="modal modal-blur fade" id="modal-inputjamkerja" tabindex="-1" role="dialog" aria-hidden="true">
                          <div class="modal-dialog modal-3 modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Jam Kerja</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form action="/jam_kerja/store" method="POST" id="frmJamKerja">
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
                                <input type="text" name="kode_jam_kerja" id="kode_jam_kerja" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-relation-one-to-one"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M8 10h1v4" /><path d="M15 10h1v4" /><path d="M12 10.5l0 .01" /><path d="M12 13.5l0 .01" /></svg>
                                </span>
                                <input type="text" name="nama_jam_kerja" id="nama_jam_kerja" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                                </span>
                                <input type="time" name="awal_jam_masuk" id="awal_jam_masuk" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                                </span>
                                 <input type="time" name="jam_masuk" id="jam_masuk" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                                </span>
                                <input type="time" name="akhir_jam_masuk" id="akhir_jam_masuk" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                                </span>
                               <input type="time" name="jam_pulang" id="jam_pulang" class="form-control">
                                </div>
                                 </div>
                              </div>
                              <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary w-100">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                                   class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                   <path d="M10 14l11 -11" />
                                                   <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                                                    Simpan</button>
        </div>      <!-- form-group -->
    </div>          <!-- col-12 -->
</div>              <!-- row mt-2 -->

</form>
</div>              <!-- modal-body -->
</div>              <!-- modal-content -->
</div>              <!-- modal-dialog -->
</div>              <!-- modal -->

<!-- Modal Edit -->
<div class="modal fade" id="modal-editjamkerja" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Jam Kerja</h5>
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

    $("#btnTambahJamKerja").click(function (e) {
        e.preventDefault();

        var modal = new bootstrap.Modal(
            document.getElementById('modal-inputjamkerja')
        );

        modal.show();
    });

    $(document).on('click', '.edit', function (e) {
    e.preventDefault();

    var kode_jam_kerja = $(this).data('kode_jam_kerja');

    $.ajax({
        type: 'POST',
        url: '/jam_kerja/edit',
        data: {
            _token: '{{ csrf_token() }}',
            kode_jam_kerja: kode_jam_kerja
        },
        success: function (respond) {
            $("#loadeditform").html(respond);

            var modal = new bootstrap.Modal(
                document.getElementById('modal-editjamkerja')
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
            text: "Data Jam Kerja Akan Dihapus!",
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

   $("#frmJamKerja").submit(function () {

    if ($("#kode_jam_kerja").val() == "") {
        Swal.fire('Warning!', 'Kode Jam Kerja harus diisi!', 'warning');
        $("#kode_jam_kerja").focus();
        return false;
    }

    if ($("#nama_jam_kerja").val() == "") {
        Swal.fire('Warning!', 'Nama Jam Kerja harus diisi!', 'warning');
        $("#nama_jam_kerja").focus();
        return false;
    }

    if ($("#awal_jam_masuk").val() == "") {
        Swal.fire('Warning!', 'Awal Jam Masuk harus diisi!', 'warning');
        $("#awal_jam_masuk").focus();
        return false;
    }

    if ($("#jam_masuk").val() == "") {
        Swal.fire('Warning!', 'Jam Masuk harus diisi!', 'warning');
        $("#jam_masuk").focus();
        return false;
    }

    if ($("#akhir_jam_masuk").val() == "") {
        Swal.fire('Warning!', 'Akhir Jam Masuk harus diisi!', 'warning');
        $("#akhir_jam_masuk").focus();
        return false;
    }

    if ($("#jam_pulang").val() == "") {
        Swal.fire('Warning!', 'Jam Pulang harus diisi!', 'warning');
        $("#jam_pulang").focus();
        return false;
    }

    return true;
});

});
</script>
@endpush