@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                Data Karyawan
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
                            <a href="#" class="btn btn-primary" id="btnTambahkaryawan">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                class="icon icon-tabler icons-tabler-outline icon-tabler-user-plus">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                <path d="M16 19h6" />
                                <path d="M19 16v6" />
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4" /></svg>
                                Tambah Data</a>

        </div>
       </div>
                    <div class="row mt-2">
                        <div class="col-12">
                    <form action="/karyawan" method="GET">
                         <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <input type="text" name="nama_karyawan" id="nama_karyawan" class="form-control" 
                                placeholder="Nama Karyawan" value="{{ Request('nama_karyawan') }}">
                                </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                       <select name="jabatan" id="jabatan_search" class="form-select">
    <option value="">Pilih Jabatan</option>

    @foreach($jabatan as $j)
        <option value="{{ $j->kode_jabatan }}"
            {{ request('jabatan') == $j->kode_jabatan ? 'selected' : '' }}>
            {{ $j->nama_jabatan }}
        </option>
    @endforeach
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
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>Jabatan</th>
                        <th>No Handphone</th>
                        <th>Foto</th>
                        <th>Departemen</th>
                        <th>Kode Cabang</th>
                        <th>Aksi</th>
                    </tr>
</thead>
                    <tbody>
@foreach ($karyawan as $d)
<tr>
    <td>{{ ($karyawan->currentPage()-1) * $karyawan->perPage() + $loop->iteration }}</td>
    <td>{{ $d->nik }}</td>
    <td>{{ $d->nama_lengkap }}</td>
    <td>{{ $d->nama_jabatan }}</td>
    <td>{{ $d->no_hp }}</td>

    <td>
        @if($d->foto != null && file_exists(public_path('storage/uploads/karyawan/'.$d->foto)))
            <img src="{{ asset('storage/uploads/karyawan/'.$d->foto) }}"
                 class="avatar"
                 width="40">
        @else
            <img src="{{ asset('img/no-photo.png') }}"
                 class="avatar"
                 width="40">
        @endif
    </td>

    <td>{{ $d->nama_dept }}</td>
    <td>{{ $d->nama_cabang }}</td>

   <td>
    <a href="#" class="btn btn-primary btn-sm edit"
   data-nik="{{ $d->nik }}">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="24" height="24"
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
    
    <a href="/jam_kerja/setjamkerja/{{ $d->nik }}" class="btn btn-muted btn-sm">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
        viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="icon icon-tabler icon-tabler-settings">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .61 2.296 .07 2.572 -1.065z"/>
        <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/>
    </svg>
</a>
<form action="/karyawan/resetpassword/{{ $d->nik }}"
      method="POST"
      style="display:inline">
    @csrf

    <button type="submit"
            class="btn btn-success btn-sm resetpassword-confirm">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="24"
             height="24"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round"
             class="icon icon-tabler icon-tabler-lock-open">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -6"/>
            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
            <path d="M8 11v-5a4 4 0 0 1 8 0"/>
        </svg>
    </button>
</form>
    <form action="/karyawan/delete/{{ $d->nik }}"
          method="POST"
          style="display:inline">
        @csrf
        <button type="submit"
        class="btn btn-danger btn-sm delete-confirm">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" 
stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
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
            {{ $karyawan->links('vendor.pagination.bootstrap-5') }}
</div>
        </div>

</div>
</div>
            
</div>
</div>
</div>
</div>
 <div class="modal modal-blur fade"
     id="modal-inputkaryawan"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Karyawan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form action="/karyawan/store" method="POST" id="frmKaryawan" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-barcode"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M4 7v-1a2 2 0 0 1 2 -2h2" /><path d="M4 17v1a2 2 0 0 0 2 2h2" /><path d="M16 4h2a2 2 0 0 1 2 2v1" /><path d="M16 20h2a2 2 0 0 0 2 -2v-1" /><path d="M5 11h1v2h-1l0 -2" /><path d="M10 11l0 2" /><path d="M14 11h1v2h-1l0 -2" /><path d="M19 11l0 2" /></svg>
                                </span>
                                <input type="text" value="" id="nik" class="form-control" placeholder="Nik" name="nik" >
                                </div>
                                 </div>
                              </div>
                               </div>
                              <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                                </span>
                                <input type="text" value="" id="nama_lengkap" class="form-control" name= "nama_lengkap" placeholder="Nama Karyawan">
                                </div>
                                 </div>
                                 </div>
                              </div>
                              <div class="row">
                                        <div class="col-12">
                                            <div class="input-icon mb-3">
                                                 <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="24"
                 height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 class="icon icon-tabler icon-tabler-briefcase">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9"/>
                <path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2"/>
                <path d="M12 12l0 .01"/>
                <path d="M3 13a20 20 0 0 0 18 0"/>
            </svg>
        </span>
                              <select name="kode_jabatan"
        id="jabatan_tambah"
        class="form-select"
        required>

    <option value="">Pilih Jabatan</option>

    @foreach($jabatan as $j)
        <option value="{{ $j->kode_jabatan }}"
                data-dept="{{ $j->kode_dept }}">
            {{ $j->nama_jabatan }}
        </option>
    @endforeach

</select>
                                </div>
                                 </div>
                                  </div>
                              </div>
                              <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-whatsapp"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" /><path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" /></svg>
                                </span>
                                <input type="text" value="" id="no_hp" class="form-control" name= "no_hp" placeholder="No HP">
                                </div>
                                 </div>
                              </div>
                               </div>
                                            <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user-circle"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 10a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" /></svg>
        </span>
                                <input type="file" name="foto" class="form-control">       
                                </div>
                                 </div>
                                 </div>
                                 </div>
                                 <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="mb-3">
                                            <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="24"
                 height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 class="icon icon-tabler icon-tabler-briefcase">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9"/>
                <path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2"/>
                <path d="M12 12l0 .01"/>
                <path d="M3 13a20 20 0 0 0 18 0"/>
            </svg>
        </span>
                                 <select id="kode_dept_tambah"
        class="form-select"
        disabled>

    <option value="">Pilih Departemen</option>

    @foreach($departemen as $dept)
        <option value="{{ $dept->kode_dept }}">
            {{ $dept->kode_dept }} - {{ $dept->nama_dept }}
        </option>
    @endforeach

</select>

<input type="hidden"
       name="kode_dept"
       id="kode_dept_hidden">
                                        </div>
                              </div>
                               </div>
                                </div>
                              <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-skyscraper"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 21l18 0" /><path d="M5 21v-14l8 -4v18" /><path d="M19 21v-10l-6 -4" /><path d="M9 9l0 .01" /><path d="M9 12l0 .01" /><path d="M9 15l0 .01" /><path d="M9 18l0 .01" /></svg>
        </span>
                                 <select name="kode_cabang" id="kode_cabang" class="form-select">
                                            <option value="">Cabang</option>
                                           @foreach ($cabang as $d)
<option value="{{ $d->kode_cabang }}">
    {{ $d->nama_cabang }}
</option>
@endforeach
                                        </select>
                                        </div>
                                        </div>
                              </div>
                              <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <button type="submit"
        class="btn btn-primary w-100">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                                   class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                   <path d="M10 14l11 -11" />
                                                   <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                                                    Simpan</button>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection

@section('modal')
<div class="modal fade"
     id="modal-editkaryawan"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Karyawan</h5>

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

    // ==========================
    // Modal Tambah Karyawan
    // ==========================
    $("#btnTambahkaryawan").click(function(e){
        e.preventDefault();

        let modalTambah = new bootstrap.Modal(
            document.getElementById('modal-inputkaryawan')
        );

        modalTambah.show();
    });


    // ==========================
    // Auto Departemen Tambah
    // ==========================
    $(document).on(
        'change',
        '#jabatan_tambah',
        function(){

            let dept = $(this)
                        .find(':selected')
                        .data('dept');

            $('#kode_dept_tambah').val(dept);
            $('#kode_dept_hidden').val(dept);
        }
    );


    // ==========================
    // Auto Departemen Edit
    // ==========================
    $(document).on(
        'change',
        '#jabatan_edit',
        function(){

            let dept = $(this)
                        .find(':selected')
                        .data('dept');

            $('#kode_dept_edit').val(dept);
        }
    );


    // ==========================
    // Modal Edit Karyawan
    // ==========================
    $(document).on(
        'click',
        '.edit',
        function(e){

            e.preventDefault();

            let nik = $(this).data('nik');

            $.ajax({
                type : 'POST',
                url  : '/karyawan/edit',
                data : {
                    _token : '{{ csrf_token() }}',
                    nik    : nik
                },

                success:function(respond){

                    $('#loadeditform').html(respond);

                    let modalEdit =
                        new bootstrap.Modal(
                            document.getElementById(
                                'modal-editkaryawan'
                            )
                        );

                    modalEdit.show();

                    setTimeout(function(){
                        $("#jabatan_edit")
                            .trigger("change");
                    },100);
                },

                error:function(xhr){
                    console.log(xhr.responseText);
                }
            });

        }
    );


    // ==========================
    // Delete Confirm
    // ==========================
    $(document).on(
        'click',
        '.delete-confirm',
        function(e){

            e.preventDefault();

            let form = $(this).closest("form");

            Swal.fire({
                title: "Yakin?",
                text: "Data karyawan akan dihapus!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {

                if(result.isConfirmed){
                    form.submit();
                }

            });
        }
    );


    // ==========================
    // Validasi Form Tambah
    // ==========================
    $("#frmKaryawan").submit(function(e){

        let nik          = $(this)
                            .find("[name='nik']")
                            .val();

        let nama_lengkap = $(this)
                            .find("[name='nama_lengkap']")
                            .val();

        let jabatan      = $(this)
                            .find("[name='kode_jabatan']")
                            .val();

        let no_hp        = $(this)
                            .find("[name='no_hp']")
                            .val();

        let kode_dept    = $(this)
                            .find("[name='kode_dept']")
                            .val();

        let kode_cabang  = $(this)
                            .find("[name='kode_cabang']")
                            .val();


        if($.trim(nik) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'NIK Harus Diisi!',
                'warning'
            );
            return false;
        }

        if($.trim(nama_lengkap) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Nama Karyawan Harus Diisi!',
                'warning'
            );
            return false;
        }

        if($.trim(jabatan) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Jabatan Harus Dipilih!',
                'warning'
            );
            return false;
        }

        if($.trim(no_hp) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Nomor HP Harus Diisi!',
                'warning'
            );
            return false;
        }

        if($.trim(kode_dept) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Departemen Harus Dipilih!',
                'warning'
            );
            return false;
        }

        if($.trim(kode_cabang) === ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Cabang Harus Dipilih!',
                'warning'
            );
            return false;
        }

    });


    // ==========================
    // Validasi Form Edit
    // ==========================
    $(document).on(
        'submit',
        '#frmEditKaryawan',
        function(e){

            let nama_lengkap = $(this)
                                .find("[name='nama_lengkap']")
                                .val();

            let jabatan = $(this)
                            .find("[name='kode_jabatan']")
                            .val();

            let no_hp = $(this)
                            .find("[name='no_hp']")
                            .val();

            let cabang = $(this)
                            .find("[name='kode_cabang']")
                            .val();


            if($.trim(nama_lengkap) === ''){
                e.preventDefault();

                Swal.fire(
                    'Warning!',
                    'Nama Karyawan Harus Diisi!',
                    'warning'
                );

                return false;
            }

            if($.trim(jabatan) === ''){
                e.preventDefault();

                Swal.fire(
                    'Warning!',
                    'Jabatan Harus Dipilih!',
                    'warning'
                );

                return false;
            }

            if($.trim(no_hp) === ''){
                e.preventDefault();

                Swal.fire(
                    'Warning!',
                    'Nomor HP Harus Diisi!',
                    'warning'
                );

                return false;
            }

            if($.trim(cabang) === ''){
                e.preventDefault();

                Swal.fire(
                    'Warning!',
                    'Cabang Harus Dipilih!',
                    'warning'
                );

                return false;
            }

        }
    );
    // ==========================
// Hapus Karyawan
// ==========================
$(document).on('click','.delete-karyawan-confirm',function(e){

    e.preventDefault();

    let form = $(this).closest('form');

    Swal.fire({
        title: 'Hapus Data Karyawan?',
        text: 'Data karyawan yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){
            form.submit();
        }

    });

});

});
</script>
@endpush