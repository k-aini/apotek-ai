<head>
    @include('includes.main-css')
</head>

<x-guest-layout>
    <div class="col-lg-12 w-full p-6" style="align-content: center; height: 100dvh;">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="h3 fw-semibold">Presensi Kehadiran</h1>
                <p class="fs-6 fw-semibold text-secondary">{{ $rapat->tema }}</p>
            </div>
        </div>
        <div class="row mt-6">
            <div class="card col-lg-5 py-4" style="margin: 0 auto;">
                <form name="form_absensi" id="form_absensi" autocomplete="off" method="POST" action="{{ $url }}">
                    @csrf
                    <div class="col-lg-6" style="margin: 0 auto;">
                        <input id="id_booking" name="id_booking" type="text" value="{{ $rapat->id_booking }}" hidden>
                        <div class="form-group text-center mb-6">
                            <label class="form-label">Tipe Peserta Rapat</label>
                            <select class="form-select text-center" name="tipe_peserta" id="tipe_peserta" onchange="tipePesertaSelected(this.value)" tabindex="1">
                                <option disabled selected>Pilih Tipe Peserta Rapat</option>
                                <option value="1">Struktural</option>
                                <option value="2">Unit</option>
                                <option value="3">Pihak Luar</option>
                            </select>
                        </div>
                        <div id="input_group" class="form-group text-center mb-6 hidden">
                            <label class="form-label" for="group_peserta">Unit</label>
                            <select class="form-select" name="group_peserta" id="group_peserta" onchange="groupSelected(this.value)"></select>
                        </div>
                        <div id="input_peserta_rapat" class="form-group text-center mb-6 hidden">
                            <label class="form-label" for="peserta_rapat">Nama Peserta</label>
                            <select class="form-select" name="peserta_rapat" id="peserta_rapat"></select>
                        </div>
                        <div id="input_peserta_luar" class="form-group text-center mb-6 hidden">
                            <label class="form-label" for="peserta_luar">Nama Peserta</label>
                            <input type="text" class="form-control" name="peserta_luar" id="peserta_luar"></input>
                        </div>
                        <div class="form-group text-center mb-3">
                            <label class="form-label" for="signature">Tanda Tangan</label>
                            <canvas id="signature" name="signature" class="w-full border rounded-md" style="touch-action: none; height: 160px; cursor: crosshair;"></canvas>
                        </div>
                        <div class="form-group text-center">
                            <button type="button" id="clear" class="btn btn-danger btn-sm" style="margin-inline: 2px;">
                                Hapus
                            </button>
                            <button type="submit" class="btn-submit btn btn-primary btn-sm" style="margin-inline: 2px;">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    @include('includes.main-js')
    <script src="{{ asset('/js/absen-masuk-tl.js?v=' . time()) }}"></script>
</x-guest-layout>
