@extends('layouts.absensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>

    <div class="pageTitle">
        Pengajuan Izin
    </div>

    <div class="right"></div>
</div>
@endsection

@section('content')

<div class="section mt-3">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <form action="{{ url('/izin/store') }}"
                  method="POST"
                  id="frmIzin">

                @csrf

                <!-- Jenis Pengajuan -->
                <div class="form-group boxed">
                    <div class="input-wrapper">
                        <label class="label">Jenis Pengajuan</label>

                        <select name="status" class="form-control">
                            <option value="">Pilih Jenis Pengajuan</option>
                            <option value="i">Izin</option>
                            <option value="s">Sakit</option>
                            <option value="c">Cuti</option>
                        </select>
                    </div>
                </div>

                <!-- Tanggal Mulai -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">
                        <label class="label">Tanggal Mulai</label>

                        <input type="date"
                               class="form-control"
                               name="tgl_izin_dari">
                    </div>
                </div>

                <!-- Tanggal Sampai -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">
                        <label class="label">Tanggal Sampai</label>

                        <input type="date"
                               class="form-control"
                               name="tgl_izin_sampai">
                    </div>
                </div>

                <!-- Jumlah Hari -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">
                        <label class="label">Jumlah Hari</label>

                        <input type="text"
                               class="form-control"
                               id="jumlah_hari"
                               name="jumlah_hari"
                               readonly>
                    </div>
                </div>

                <!-- Keterangan -->
                <div class="form-group boxed mt-2">
                    <div class="input-wrapper">

                        <label class="label">Keterangan</label>

                        <select name="keterangan"
                                class="form-control">

                            <option value="">Pilih Keterangan</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Urusan Keluarga">Urusan Keluarga</option>
                            <option value="Keluarga Meninggal">Keluarga Meninggal</option>
                            <option value="Cuti Melahirkan">Cuti Melahirkan</option>

                        </select>

                    </div>
                </div>

                <button type="submit"
                        class="btn btn-primary btn-block mt-3">

                    <ion-icon name="paper-plane-outline"></ion-icon>
                    Ajukan Izin

                </button>

            </form>

        </div>
    </div>

</div>

@push('myscript')
<script>

$(function(){

    const mulai  = document.querySelector('[name="tgl_izin_dari"]');
    const sampai = document.querySelector('[name="tgl_izin_sampai"]');
    const jumlah = document.getElementById('jumlah_hari');

    function hitungHari(){

        if(mulai.value && sampai.value){

            let tglMulai  = new Date(mulai.value);
            let tglSampai = new Date(sampai.value);

            if(tglSampai < tglMulai){

                Swal.fire(
                    'Warning!',
                    'Tanggal tidak boleh lebih kecil dari tanggal mulai',
                    'warning'
                );

                sampai.value = '';
                jumlah.value = '';

                return;
            }

            let selisih =
                (tglSampai - tglMulai) /
                (1000 * 60 * 60 * 24);

            let totalHari = selisih + 1;

            jumlah.value = totalHari + ' hari';
        }
    }

    mulai.addEventListener('change', hitungHari);
    sampai.addEventListener('change', hitungHari);


    $('#frmIzin').submit(function(e){

    let tgl_mulai = $("input[name='tgl_izin_dari']").val();

let hariIni = new Date();
hariIni.setHours(0,0,0,0);

let tanggalMulai = new Date(tgl_mulai);

if(tanggalMulai < hariIni){
    e.preventDefault();

    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: 'Tanggal tidak boleh kurang dari hari ini',
        confirmButtonText: 'OK'
    });

    return false;
}

        let status      = $("select[name='status']").val();
        let tgl_dari    = $("input[name='tgl_izin_dari']").val();
        let tgl_sampai  = $("input[name='tgl_izin_sampai']").val();
        let keterangan  = $("select[name='keterangan']").val();

        if(status == ''){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Jenis pengajuan wajib dipilih',
                'warning'
            );

            return false;
        }

        if(tgl_dari == ''){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Tanggal mulai wajib diisi',
                'warning'
            );

            return false;
        }

        if(tgl_sampai == ''){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Tanggal sampai wajib diisi',
                'warning'
            );

            return false;
        }

        if(keterangan == ''){
            e.preventDefault();

            Swal.fire(
                'Warning!',
                'Keterangan wajib dipilih',
                'warning'
            );

            return false;
        }

    });

});

</script>
@endpush

@endsection