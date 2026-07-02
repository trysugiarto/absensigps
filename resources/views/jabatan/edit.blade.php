<form action="/jabatan/update" method="POST" id="frmEditJabatan">
    @csrf

    <!-- Kode Jabatan -->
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
                         class="icon icon-tabler icon-tabler-barcode">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7v-1a2 2 0 0 1 2 -2h2"/>
                        <path d="M4 17v1a2 2 0 0 0 2 2h2"/>
                        <path d="M16 4h2a2 2 0 0 1 2 2v1"/>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-1"/>
                        <path d="M5 11h1v2h-1"/>
                        <path d="M10 11v2"/>
                        <path d="M14 11h1v2h-1"/>
                        <path d="M19 11v2"/>
                    </svg>
                </span>

                <!-- Simpan kode lama -->
                <input type="hidden"
                       name="kode_jabatan_old"
                       value="{{ $jabatan->kode_jabatan }}">

                <input type="text"
                       class="form-control"
                       name="kode_jabatan"
                       id="kode_jabatan"
                       placeholder="Kode Jabatan"
                       value="{{ $jabatan->kode_jabatan }}">
            </div>
            </div>
        </div>
    </div>

    <!-- Nama Jabatan -->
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
                         class="icon icon-tabler icon-tabler-user">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                    </svg>
                </span>

                <input type="text"
                       class="form-control"
                       name="nama_jabatan"
                       id="nama_jabatan"
                       placeholder="Nama Jabatan"
                       value="{{ $jabatan->nama_jabatan }}">
            </div>
            </div>
        </div>
    </div>

    <!-- Departemen -->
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
                         class="icon icon-tabler icon-tabler-building">
                        <path stroke="none"
                              d="M0 0h24v24H0z"
                              fill="none"/>
                        <path d="M3 21h18"/>
                        <path d="M9 8h1"/>
                        <path d="M9 12h1"/>
                        <path d="M9 16h1"/>
                        <path d="M14 8h1"/>
                        <path d="M14 12h1"/>
                        <path d="M14 16h1"/>
                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                    </svg>
                </span>

                <select name="kode_dept"
                        id="kode_dept"
                        class="form-select"
                        required>

                    <option value="">Pilih Departemen</option>

                    @foreach($departemen as $dept)
                        <option value="{{ $dept->kode_dept }}"
                            {{ $jabatan->kode_dept == $dept->kode_dept ? 'selected' : '' }}>
                            {{ $dept->kode_dept }} - {{ $dept->nama_dept }}
                        </option>
                    @endforeach

                </select>

            </div>
        </div>
    </div>
</div>

    <!-- Tombol Update -->
    <div class="row mt-3">
        <div class="col-12">
            
            <button type="submit" class="btn btn-primary w-100">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="icon icon-tabler icon-tabler-send">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11"/>
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5"/>
                </svg>
                Update Data
            </button>
        </div>
    </div>
</form>

<script>
$(document).on('submit', '#frmEditJabatan', function(e){

    let kode_jabatan = $(this).find('input[name="kode_jabatan"]').val();
    let nama_jabatan = $(this).find('input[name="nama_jabatan"]').val();
    let kode_dept    = $(this).find('select[name="kode_dept"]').val();

    console.log(kode_jabatan);
    console.log(nama_jabatan);
    console.log(kode_dept);

    if($.trim(kode_jabatan) === ''){
        e.preventDefault();
        Swal.fire(
            'Warning!',
            'Kode Jabatan harus diisi!',
            'warning'
        );
        return false;
    }

    if($.trim(nama_jabatan) === ''){
        e.preventDefault();
        Swal.fire(
            'Warning!',
            'Nama Jabatan harus diisi!',
            'warning'
        );
        return false;
    }

    if(kode_dept === ''){
        e.preventDefault();
        Swal.fire(
            'Warning!',
            'Departemen harus dipilih!',
            'warning'
        );
        return false;
    }
});
</script>