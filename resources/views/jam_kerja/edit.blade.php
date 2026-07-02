<form action="/jam_kerja/update" method="POST" id="frmEditJamKerja">
    @csrf

    <div class="row">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-barcode">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7v-1a2 2 0 0 1 2 -2h2"/>
                        <path d="M4 17v1a2 2 0 0 0 2 2h2"/>
                        <path d="M16 4h2a2 2 0 0 1 2 2v1"/>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-1"/>
                        <path d="M5 11h1v2h-1z"/>
                        <path d="M10 11v2"/>
                        <path d="M14 11h1v2h-1z"/>
                        <path d="M19 11v2"/>
                    </svg>
                </span>            
                  <!-- Simpan kode lama -->
<input type="hidden"
       name="kode_jam_kerja_old"
       value="{{ $jam_kerja->kode_jam_kerja }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="kode_jam_kerja"
       id="kode_jam_kerja"
       value="{{ $jam_kerja->kode_jam_kerja }}">
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-relation-one-to-one"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M8 10h1v4" /><path d="M15 10h1v4" /><path d="M12 10.5l0 .01" /><path d="M12 13.5l0 .01" /></svg>
                </span>                
                  <!-- Simpan kode lama -->
<input type="hidden"
       name="nama_jam_kerja_old"
       value="{{ $jam_kerja->nama_jam_kerja }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="nama_jam_kerja"
       id="nama_jam_kerja"
       value="{{ $jam_kerja->nama_jam_kerja }}"> 
            </div>
        </div>
    </div>

   <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                </span>                
                <!-- Simpan kode lama -->
<input type="hidden"
       name="awal_jam_masuk_old"
       value="{{ $jam_kerja->awal_jam_masuk }}">

<!-- Kode departemen yang boleh diubah -->
<input type="time"
       class="form-control"
       name="awal_jam_masuk"
       id="awal_jam_masuk"
       step="1"
       value="{{ $jam_kerja->awal_jam_masuk }}"> 
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                </span>                
                 <!-- Simpan kode lama -->
<input type="hidden"
       name="jam_masuk_old"
       value="{{ $jam_kerja->jam_masuk }}">

<!-- Kode departemen yang boleh diubah -->
<input type="time"
       class="form-control"
       name="jam_masuk"
       id="jam_masuk"
       step="1"
       value="{{ $jam_kerja->jam_masuk }}"> 
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                </span>                
                 <!-- Simpan kode lama -->
<input type="hidden"
       name="akhir_jam_masuk_old"
       value="{{ $jam_kerja->akhir_jam_masuk }}">

<!-- Kode departemen yang boleh diubah -->
<input type="time"
       class="form-control"
       name="akhir_jam_masuk"
       id="akhir_jam_masuk"
       step="1"
       value="{{ $jam_kerja->akhir_jam_masuk }}"> 
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 7v5l3 3" /></svg>
                </span>                
                 <!-- Simpan kode lama -->
<input type="hidden"
       name="jam_pulang_old"
       value="{{ $jam_kerja->jam_pulang }}">

<!-- Kode departemen yang boleh diubah -->
<input type="time"
       class="form-control"
       name="jam_pulang"
       id="jam_pulang"
       step="1"
       value="{{ $jam_kerja->jam_pulang }}"> 
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-12">
            <button class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M10 14l11 -11" />
                <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                Update Data
            </button>
        </div>
    </div>
</form>
<script>
$(document).on('submit', '#frmEditJamKerja', function (e) {

    var kode_jam_kerja = $(this).find('[name="kode_jam_kerja"]').val().trim();
    var nama_jam_kerja = $(this).find('[name="nama_jam_kerja"]').val().trim();
    var awal_jam_masuk = $(this).find('[name="awal_jam_masuk"]').val().trim();
    var akhir_jam_masuk = $(this).find('[name="akhir_jam_masuk"]').val().trim();
    var jam_masuk = $(this).find('[name="jam_masuk"]').val().trim();
    var jam_pulang = $(this).find('[name="jam_pulang"]').val().trim();    

    if (kode_jam_kerja == '' || nama_jam_kerja == '' || awal_jam_masuk == '' || akhir_jam_masuk == '' || jam_masuk == '' || jam_pulang == '') {

        e.preventDefault();

        Swal.fire(
            'Warning!',
            'Semua field harus diisi!',
            'warning'
        );

        return false;
    }

});
</script>