@extends('layouts.admin.tabler')
@section('content')
<div class="page-header d-print-none mb-3">
    <div class="row g-2 align-items-center">
        <div class="col">
            <h1 class="page-title fw-bold" style="font-size:25px;">
                User Administrator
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
                            <a href="#" class="btn btn-primary" id="btnTambahAdmin">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                class="icon icon-tabler icons-tabler-outline icon-tabler-user-plus">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                <path d="M16 19h6" />
                                <path d="M19 16v6" />
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4" /></svg>
                                Tambah Administrator</a>

        </div>
       </div>
                    <div class="row mt-2">
                        <div class="col-12">
                    <form action="/user_admin" method="GET">
                         <div class="row">
                        <div class="col-10">
                            <div class="form-group">
                                <select name="name" class="form-select" id="">
                                    <option value="">Semua Administrator</option>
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
 </div>
  </div>

</form>
<div class="table-responsive">
<table class="table table-striped table-hover table-bordered">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($admin as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->email }}</td>
            <td>
    @if($d->email == 'try.sugiarto05@gmail.com')

    <span class="badge bg-danger text-white">
    SUPER ADMIN
</span>

@else

    <a href="#" class="btn btn-primary btn-sm edit"
       data-id="{{ $d->id }}">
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

    <form action="/user_admin/resetpassword/{{ $d->id }}"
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

    <form action="/user_admin/delete/{{ $d->id }}"
          method="POST"
          style="display:inline">
        @csrf
        <button type="submit"
                class="btn btn-danger btn-sm delete-confirm">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="24"
                 height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M4 7l16 0" />
                <path d="M10 11l0 6" />
                <path d="M14 11l0 6" />
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
            </svg>
        </button>
    </form>

@endif
</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
<div class="modal modal-blur fade"
     id="modal-inputadmin"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Tambah Data Administrator</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <form action="/user_admin/store" method="POST" id="frmUserAdmin" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                                </span>
                                <input type="text" value="" id="name" class="form-control" placeholder="Nama" name="name" >
                                </div>
                                 </div>
                              </div>
                               </div>
                              <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mail"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M3 7l9 6l9 -6" /></svg>
                                </span>
                                <input type="text" value="" id="email" class="form-control" name= "email" placeholder="email">
                                </div>
                                 </div>
                                 </div>
                              </div>
        <div class="row">
    <div class="col-12">
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lock-open"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -6" /><path d="M11 16a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M8 11v-5a4 4 0 0 1 8 0" /></svg>
                    </span>
                                <input type="text" value="" id="password" class="form-control" name="password" placeholder="password">
                                </div>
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
</div>
</div>
</div>
</form>
</div>
</div>
</div>
@endsection

@section('modal')
<div class="modal fade"
     id="modal-editadmin"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Administrator</h5>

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

@if ($errors->any())
<script>
Swal.fire({
    icon: 'error',
    title: 'Validasi Gagal',
    text: '{{ $errors->first() }}',
    confirmButtonText: 'OK'
});
</script>
@endif
@if(Session::has('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ Session::get("success") }}',
    confirmButtonText: 'OK'
});
</script>
@endif

@if(Session::has('warning'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ Session::get("warning") }}',
    confirmButtonText: 'OK'
});
</script>
@endif

<script>
$(function(){

    // ==========================
    // Tambah Administrator
    // ==========================
    $('#btnTambahAdmin').click(function(e){
        e.preventDefault();

        const modalTambah = new bootstrap.Modal(
            document.getElementById('modal-inputadmin')
        );

        modalTambah.show();
    });

    // ==========================
    // Edit Administrator
    // ==========================
    $(document).on('click','.edit',function(e){

        e.preventDefault();

        let id = $(this).data('id');

        $.ajax({
            type: 'POST',
            url: '/user_admin/edit',
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },

            success: function(respond){

                $('#loadeditform').html(respond);

                const modalEdit = new bootstrap.Modal(
                    document.getElementById('modal-editadmin')
                );

                modalEdit.show();
            },

            error: function(xhr){
                console.log(xhr.responseText);

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Data administrator gagal dimuat.'
                });
            }
        });

    });

    // ==========================
    // Reset Password
    // ==========================
    $(document).on('click','.resetpassword-confirm',function(e){

        e.preventDefault();

        let form = $(this).closest('form');

        Swal.fire({
            title: 'Reset Password?',
            text: 'Password administrator akan diubah menjadi 123456',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

    // ==========================
    // Hapus Administrator
    // ==========================
    $(document).on('click','.delete-confirm',function(e){

        e.preventDefault();

        let form = $(this).closest('form');

        Swal.fire({
            title: 'Hapus Administrator?',
            text: 'Data administrator yang dihapus tidak dapat dikembalikan.',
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
    // ==========================
// Validasi Tambah Admin
// ==========================
$('#frmUserAdmin').submit(function(e){

    let name = $('#name').val().trim();
    let email = $('#email').val().trim();
    let password = $('#password').val().trim();

    if(name == ''){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Nama administrator wajib diisi'
        });

        return false;
    }

    if(email == ''){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Email administrator wajib diisi'
        });

        return false;
    }

    if(password == ''){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Password administrator wajib diisi'
        });

        return false;
    }

    if(password.length < 6){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Password harus terdiri dari 6 digit'
        });

        return false;
    }

    if(password.length > 6){
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Password harus terdiri dari 6 digit'
        });

        return false;
    }

});

});
</script>

@endpush