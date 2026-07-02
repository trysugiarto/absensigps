@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Data Jabatan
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
                            <a href="#" class="btn btn-primary" id="btnTambahjabatan">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></svg>
                                Tambah Data</a>

        </div>
       </div>
                    <div class="row mt-2">
                        <div class="col-12">
                    <form action="/jabatan" method="GET">
                         <div class="row">
                        <div class="col-10">
                            <div class="form-group">
                                <input type="text" name="nama_jabatan" id="nama_jabatan_search" class="form-control" 
                                placeholder="Jabatan" value="{{ Request('nama_nama_jabatan') }}">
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
<div class="table-responsive">
    <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Jabatan</th>
                        <th>Nama Jabatan</th>
                        <th>Kode Dept</th>
                        <th>Aksi</th>
                    </tr>
</thead>
                    <tbody>
                        @foreach ($jabatan as $d)
                        <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->kode_jabatan }}</td>
    <td>{{ $d->nama_jabatan }}</td>
    <td>{{ $d->nama_dept }}</td>

    <td class="text-center">
        <div class="d-flex justify-content-center gap-1">

            <a href="#"
   class="btn btn-primary btn-sm editjabatan"
   data-kode_jabatan="{{ $d->kode_jabatan }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="16"
                     height="16"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="icon icon-tabler icon-tabler-edit">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415"/>
                    <path d="M16 5l3 3"/>
                </svg>
            </a>

            <form action="/jabatan/{{ $d->kode_jabatan }}/delete"
                  method="POST"
                  class="d-inline">
                @csrf

                <button type="submit"
                        class="btn btn-danger btn-sm delete-confirm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="16"
                         height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         class="icon icon-tabler icon-tabler-trash">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7l16 0"/>
                        <path d="M10 11l0 6"/>
                        <path d="M14 11l0 6"/>
                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                    </svg>
                </button>
            </form>

        </div>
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
@endsection
@section('modal')
 <div class="modal modal-blur fade" id="modal-inputjabatan" tabindex="-1" role="dialog" aria-hidden="true">
                          <div class="modal-dialog modal-3 modal-dialog-centered" role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Jabatan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form action="/jabatan/store" method="POST" id="frmJabatan">
                                    @csrf
                                    <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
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
                                <input type="text" value="" id="kode_jabatan" class="form-control" placeholder="Kode Jabatan" name="kode_jabatan" >
                                </div>
                                 </div>
                              </div>
                              <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></svg>
                                </span>
                                <input type="text" value="" id="nama_jabatan" class="form-control" name= "nama_jabatan" placeholder="Nama Jabatan">
                                </div>
                                 </div>
                              </div>
                              <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></svg>
</span>
            <select name="kode_dept" class="form-select" required>
                <option value="">Pilih Departemen</option>
                @foreach($departemen as $dept)
                    <option value="{{ $dept->kode_dept }}">
                        {{ $dept->kode_dept }} - {{ $dept->nama_dept }}
                    </option>
                @endforeach
            </select>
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
<div class="modal fade"
     id="modal-editjabatan"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Edit Data Jabatan
                </h5>

                <button type="button"
                        class="btn-close"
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
$(function(){

    /*
    ==========================================
    MODAL TAMBAH JABATAN
    ==========================================
    */
    $("#btnTambahjabatan").click(function(e){
        e.preventDefault();

        const modalTambah = new bootstrap.Modal(
            document.getElementById('modal-inputjabatan')
        );

        modalTambah.show();
    });


    /*
    ==========================================
    EDIT JABATAN
    ==========================================
    */
    $(document).on('click', '.editjabatan', function(e){

        e.preventDefault();

        let kode_jabatan = $(this).data('kode_jabatan');

        console.log("Klik Edit :", kode_jabatan);

        $.ajax({
            type: 'POST',
            url: '/jabatan/edit',
            data: {
                _token: '{{ csrf_token() }}',
                kode_jabatan: kode_jabatan
            },

            beforeSend:function(){
                $("#loadeditform").html(`
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary"
                             role="status">
                        </div>
                        <div class="mt-2">
                            Memuat data...
                        </div>
                    </div>
                `);
            },

            success:function(respond){

                console.log("AJAX BERHASIL");

                /*
                ==========================================
                Memindahkan modal ke body agar tidak
                tertutup oleh layout Tabler
                ==========================================
                */
                $('#modal-editjabatan')
                    .appendTo('body');

                /*
                ==========================================
                Isi form edit
                ==========================================
                */
                $("#loadeditform")
                    .html(respond);

                /*
                ==========================================
                Tampilkan modal
                ==========================================
                */
                let modalEdit =
                    bootstrap.Modal.getOrCreateInstance(
                        document.getElementById(
                            'modal-editjabatan'
                        )
                    );

                modalEdit.show();

                console.log("MODAL DITAMPILKAN");
            },

            error:function(xhr){

                console.log(xhr.responseText);

                Swal.fire(
                    'Error!',
                    'Gagal memuat data jabatan.',
                    'error'
                );
            }
        });
    });


    /*
    ==========================================
    DELETE CONFIRM
    ==========================================
    */
    $(document).on(
        'click',
        '.delete-confirm',
        function(e){

            e.preventDefault();

            let form =
                $(this).closest('form');

            Swal.fire({
                title:'Yakin?',
                text:'Data Jabatan Akan Dihapus!',
                icon:'warning',
                showCancelButton:true,
                confirmButtonColor:'#d33',
                cancelButtonColor:'#3085d6',
                confirmButtonText:'Ya, Hapus!',
                cancelButtonText:'Batal'
            }).then((result)=>{

                if(result.isConfirmed){
                    form.submit();
                }

            });
    });


    /*
    ==========================================
    VALIDASI FORM TAMBAH JABATAN
    ==========================================
    */
    $("#frmJabatan").submit(function(e){

        let kode_jabatan = $(this)
            .find('[name="kode_jabatan"]')
            .val();

        let nama_jabatan = $(this)
            .find('[name="nama_jabatan"]')
            .val();

        let kode_dept = $(this)
            .find('[name="kode_dept"]')
            .val();

        if(kode_jabatan == ""){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Kode Jabatan Harus Diisi!',
                'warning'
            );

            return false;
        }

        if(nama_jabatan == ""){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Nama Jabatan Harus Diisi!',
                'warning'
            );

            return false;
        }

        if(kode_dept == ""){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Departemen Harus Dipilih!',
                'warning'
            );

            return false;
        }

    });

});
</script>
@endpush