<form action="/karyawan/update" method="POST" id="frmEditKaryawan" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="nik" value="{{ $karyawan->nik }}">

    <!-- Nama Lengkap -->
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
        </span>
                <input type="text"
                       class="form-control"
                       name="nama_lengkap"
                       value="{{ $karyawan->nama_lengkap }}"
                       placeholder="Nama Lengkap">
            </div>
            </div>
        </div>
    </div>

    <!-- Jabatan -->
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

                <select name="kode_jabatan"
                        id="jabatan_edit"
                        class="form-select"
                        required>

                    <option value="">Pilih Jabatan</option>

                    @foreach($jabatan as $j)
                        <option value="{{ $j->kode_jabatan }}"
                                data-dept="{{ $j->kode_dept }}"
                                {{ $karyawan->kode_jabatan == $j->kode_jabatan ? 'selected' : '' }}>
                            {{ $j->nama_jabatan }}
                        </option>
                    @endforeach

                </select>

            </div>
        </div>
    </div>
</div>

    <!-- Nomor HP -->
    <div class="row mt-2">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-whatsapp"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9" /><path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1" /></svg>
        </span>
                <input type="text"
                       class="form-control"
                       name="no_hp"
                       value="{{ $karyawan->no_hp }}"
                       placeholder="Nomor HP">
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
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M3 21l18 0"/>
                        <path d="M5 21v-14l8 -4v18"/>
                        <path d="M19 21v-10l-6 -4"/>
                    </svg>
                </span>

                <select id="kode_dept_edit"
                        class="form-select"
                        disabled>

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
</div>

    <!-- Cabang -->
    <div class="row mt-2">
        <div class="col-12">
            <div class="mb-3">
                <div class="input-group">
        <span class="input-group-text">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-skyscraper"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M3 21l18 0" /><path d="M5 21v-14l8 -4v18" /><path d="M19 21v-10l-6 -4" /><path d="M9 9l0 .01" /><path d="M9 12l0 .01" /><path d="M9 15l0 .01" /><path d="M9 18l0 .01" /></svg>
        </span>
                <select name="kode_cabang" class="form-select" required>
                    <option value="">Pilih Cabang</option>

                    @foreach($cabang as $cb)
                        <option value="{{ $cb->kode_cabang }}"
                            {{ $karyawan->kode_cabang == $cb->kode_cabang ? 'selected' : '' }}>
                            {{ $cb->kode_cabang }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    </div>

    <!-- Foto -->
    <div class="row mt-2">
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
                                            <div class="form-group">
                                                <button type="submit"
        class="btn btn-primary w-100">
                                                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                                                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                                                   class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                   <path d="M10 14l11 -11" />
                                                   <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                                                    Update Data</button>
        
        </div>
        </div>
    </div>
</form>