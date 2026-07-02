<form action="/cabang/update" method="POST" id="frmEditCabang">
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
       name="kode_cabang_old"
       value="{{ $cabang->kode_cabang }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="kode_cabang"
       id="kode_cabang"
       value="{{ $cabang->kode_cabang }}">
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-buildings"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M4 21v-15c0 -1 1 -2 2 -2h5c1 0 2 1 2 2v15" /><path d="M16 8h2c1 0 2 1 2 2v11" /><path d="M3 21h18" /><path d="M10 12v.01" /><path d="M10 16v.01" /><path d="M10 8v.01" /><path d="M7 12v.01" /><path d="M7 16v.01" /><path d="M7 8v.01" /><path d="M17 12v.01" /><path d="M17 16v.01" /></svg>
                </span>                
                  <!-- Simpan kode lama -->
<input type="hidden"
       name="nama_cabang_old"
       value="{{ $cabang->nama_cabang }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="nama_cabang"
       id="nama_cabang"
       value="{{ $cabang->nama_cabang }}"> 
            </div>
        </div>
    </div>

   <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0" /></svg>
                </span>                
                <!-- Simpan kode lama -->
<input type="hidden"
       name="lokasi_kantor_old"
       value="{{ $cabang->lokasi_kantor }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="lokasi_kantor"
       id="lokasi_kantor"
       value="{{ $cabang->lokasi_kantor }}"> 
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                    class="icon icon-tabler icons-tabler-outline icon-tabler-radar-2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                    <path d="M15.51 15.56a5 5 0 1 0 -3.51 1.44" />
                    <path d="M18.832 17.86a9 9 0 1 0 -6.832 3.14" />
                    <path d="M12 12v9" /></svg>
                </span>                
                 <!-- Simpan kode lama -->
<input type="hidden"
       name="radius_old"
       value="{{ $cabang->radius }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="radius"
       id="radius"
       value="{{ $cabang->radius }}"> 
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
$(document).on('submit', '#frmEditCabang', function (e) {

    var kode_cabang = $(this).find('[name="kode_cabang"]').val().trim();
    var nama_cabang = $(this).find('[name="nama_cabang"]').val().trim();
    var lokasi_kantor = $(this).find('[name="lokasi_kantor"]').val().trim();
    var radius = $(this).find('[name="radius"]').val().trim();    

    if (kode_cabang == '' || nama_cabang == '' || lokasi_kantor == '' || radius == '') {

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