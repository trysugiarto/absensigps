@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">
        Pengajuan Lembur
    </div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="section mt-3">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ url('/lembur/store') }}"
                  method="POST"
                  id="frmLembur">

                @csrf

                <!-- Tanggal -->
                <div class="form-group boxed">
                    <div class="input-wrapper">

                        <label class="label">
                            Tanggal Lembur
                        </label>

                        <input type="date"
                               name="tanggal_lembur"
                               class="form-control"
                               value="{{ old('tanggal_lembur') }}">

                    </div>
                </div>

                <!-- Jam Mulai -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">

                        <label class="label">
                            Jam Mulai
                        </label>

                        <input type="time"
                               name="jam_mulai"
                               class="form-control"
                               value="{{ old('jam_mulai') }}">

                    </div>
                </div>

                <!-- Jam Selesai -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">

                        <label class="label">
                            Jam Selesai
                        </label>

                        <input type="time"
                               name="jam_selesai"
                               class="form-control"
                               value="{{ old('jam_selesai') }}">

                    </div>
                </div>

                <!-- Jumlah Jam -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">

                        <label class="label">
                            Jumlah Jam
                        </label>

                        <input type="text"
                               id="jumlah_jam"
                               name="jumlah_jam"
                               class="form-control"
                               readonly>

                    </div>
                </div>

                <!-- Pekerjaan -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">

                        <label class="label">
                            Pekerjaan Lembur
                        </label>

                        <textarea
                            name="pekerjaan"
                            rows="4"
                            class="form-control"
                            placeholder="Masukkan pekerjaan yang dilakukan saat lembur">{{ old('pekerjaan') }}</textarea>

                    </div>
                </div>

                <button type="submit"
                        class="btn btn-primary btn-block mt-3">

                    <ion-icon name="paper-plane-outline"></ion-icon>
                    Ajukan Lembur

                </button>

            </form>

        </div>
    </div>

</div>

@push('myscript')

<script>

$(function(){

    function hitungJam(){

        let mulai   = $("input[name='jam_mulai']").val();
        let selesai = $("input[name='jam_selesai']").val();

        if(mulai != '' && selesai != ''){

            let start = new Date("2000-01-01 " + mulai);
            let end   = new Date("2000-01-01 " + selesai);

            let diff = (end - start) / 1000 / 60 / 60;

            if(diff > 0){
                $("#jumlah_jam").val(diff + " Jam");
            }else{
                $("#jumlah_jam").val('');
            }
        }
    }

    $("input[name='jam_mulai']").change(function(){
        hitungJam();
    });

    $("input[name='jam_selesai']").change(function(){
        hitungJam();
    });

    $("#frmLembur").submit(function(e){

    let tanggal   = $("input[name='tanggal_lembur']").val();
    let mulai     = $("input[name='jam_mulai']").val();
    let selesai   = $("input[name='jam_selesai']").val();
    let pekerjaan = $("textarea[name='pekerjaan']").val();

    let hariIni = new Date();
    hariIni.setHours(0,0,0,0);

    let tanggalLembur = new Date(tanggal);

    if(tanggalLembur < hariIni){
        e.preventDefault();

        Swal.fire(
            'Warning!',
            'Tanggal tidak boleh kurang dari hari ini',
            'warning'
        );

        return false;
    }

    if(tanggal == ''){
        e.preventDefault();
        Swal.fire(
            'Warning!',
            'Tanggal lembur wajib diisi',
            'warning'
        );
        return false;
    }

        if(mulai == ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Jam mulai wajib diisi',
                'warning'
            );
            return false;
        }

        if(selesai == ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Jam selesai wajib diisi',
                'warning'
            );
            return false;
        }

        if(selesai <= mulai){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Jam selesai harus lebih besar dari jam mulai',
                'warning'
            );
            return false;
        }

        let start = new Date("2000-01-01 " + mulai);
        let end   = new Date("2000-01-01 " + selesai);

        let diff = (end - start) / 1000 / 60 / 60;

        if(diff < 1){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Minimal pengajuan lembur adalah 1 jam',
                'warning'
            );
            return false;
        }

        if(pekerjaan == ''){
            e.preventDefault();
            Swal.fire(
                'Warning!',
                'Pekerjaan lembur wajib diisi',
                'warning'
            );
            return false;
        }

    });

});

</script>

@endpush

@endsection