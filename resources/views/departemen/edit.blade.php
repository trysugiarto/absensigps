<form action="/departemen/update" method="POST" id="frmEditDepartemen">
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
               <!-- Simpan kode lama -->
<input type="hidden"
       name="kode_dept_old"
       value="{{ $departemen->kode_dept }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="kode_dept"
       id="kode_dept"
       value="{{ $departemen->kode_dept }}">
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                                  <!-- Download SVG icon from http://tabler.io/icons/icon/user -->
                                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2l0 -9" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></svg>
                                </span>
               <input type="hidden"
       name="kode_nama_dept_old"
       value="{{ $departemen->nama_dept }}">

<!-- Kode departemen yang boleh diubah -->
<input type="text"
       class="form-control"
       name="nama_dept"
       id="nama_dept"
       value="{{ $departemen->nama_dept }}">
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
$(document).on('submit', '#frmEditDepartemen', function (e) {

    var kode_dept = $(this).find('[name="kode_dept"]').val().trim();
    var nama_dept = $(this).find('[name="nama_dept"]').val().trim();

    if (kode_dept == '' || nama_dept == '') {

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