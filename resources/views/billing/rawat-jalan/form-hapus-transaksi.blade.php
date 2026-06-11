<form name="form_hapus_transaksi" id="form_hapus_transaksi" autocomplete="off" method="POST"
    action="{{ url('/billing-rawat-jalan/deleteData') }}">
    @csrf

    <input type="hidden" name="no_transaksi" value="{{ $no_transaksi }}">

    {{-- ------------------------------------------------------------------- --}}
    {{-- INFO TRANSAKSI (Preview, readonly) --}}
    {{-- ------------------------------------------------------------------- --}}
    <div class="alert alert-danger py-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="fa fa-exclamation-triangle fa-lg"></i>
            <div>
                <strong>Peringatan!</strong> Data berikut akan dihapus permanen dari sistem.<br>
                <small>Backup otomatis akan disimpan ke database arsip sebelum penghapusan.</small>
            </div>
        </div>
    </div>

    <div class="row mb-3">

        {{-- No. Transaksi --}}
        <div class="col-sm-6">
            <div class="form-group mb-2">
                <label class="form-label text-muted mb-1"><small>No. Transaksi</small></label>
                <input type="text" class="form-control form-control-sm bg-light"
                    value="{{ $no_transaksi }}" readonly />
            </div>
        </div>

        {{-- Nama Pasien --}}
        <div class="col-sm-6">
            <div class="form-group mb-2">
                <label class="form-label text-muted mb-1"><small>Nama Pasien</small></label>
                <input type="text" class="form-control form-control-sm bg-light"
                    value="{{ $nama_pasien }}" readonly />
            </div>
        </div>

        {{-- Tanggal Periksa --}}
        <div class="col-sm-6">
            <div class="form-group mb-2">
                <label class="form-label text-muted mb-1"><small>Tgl Periksa</small></label>
                <input type="text" class="form-control form-control-sm bg-light"
                    value="{{ isset($kunjungan->KPTGL_PERIKSA) ? \Carbon\Carbon::parse($kunjungan->KPTGL_PERIKSA)->format('d/m/Y') : '-' }}"
                    readonly />
            </div>
        </div>

        {{-- Status TRANSAKSIPASIEN --}}
        <div class="col-sm-6">
            <div class="form-group mb-2">
                <label class="form-label text-muted mb-1"><small>Data Transaksi Pasien</small></label>
                <div class="mt-1">
                    @if($has_transaksi)
                        <span class="badge badge-warning">
                            <i class="fa fa-check-circle"></i> Ada — akan ikut dihapus & diarsipkan
                        </span>
                    @else
                        <span class="badge badge-secondary">
                            <i class="fa fa-minus-circle"></i> Tidak ada
                        </span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <hr class="my-2">

    {{-- ------------------------------------------------------------------- --}}
    {{-- FORM KETERANGAN PENGHAPUSAN --}}
    {{-- ------------------------------------------------------------------- --}}
    <div class="mb-2">
        <small class="text-uppercase text-muted fw-bold" style="letter-spacing:.05em;">
            <i class="fa fa-pencil"></i> Keterangan Penghapusan
        </small>
    </div>

    <div class="row">

        {{-- USER_DEL --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">
                    User Penghapus <span class="text-danger">*</span>
                </label>
                <input type="text"
                    class="form-control"
                    name="user_del"
                    id="user_del"
                    value="{{ $default_user }}"
                    maxlength="100"
                    required />
            </div>
        </div>

        {{-- NAMA --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">
                    Nama <span class="text-danger">*</span>
                </label>
                <input type="text"
                    class="form-control"
                    name="nama"
                    id="nama"
                    value="{{ $default_user }}"
                    maxlength="100"
                    required />
            </div>
        </div>

        {{-- UNIT --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">
                    Unit <span class="text-danger">*</span>
                </label>
                <input type="text"
                    class="form-control"
                    name="unit"
                    id="unit"
                    value="IT"
                    maxlength="100"
                    required />
            </div>
        </div>

        {{-- KETERANGAN --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">
                    Keterangan / Alasan Hapus <span class="text-danger">*</span>
                </label>
                <textarea class="form-control"
                    name="keterangan"
                    id="keterangan"
                    rows="3"
                    maxlength="255"
                    placeholder="Masukkan alasan penghapusan data..."
                    required></textarea>
                <small class="text-muted float-end"><span id="char_count">0</span>/255</small>
            </div>
        </div>

    </div>

    <hr>
    <div class="form-group d-flex gap-2">
        <button type="submit" class="btn btn-danger btn-sm btn-submit">
            <i class="fa fa-trash"></i> Ya, Hapus & Arsipkan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Batal
        </button>
    </div>
</form>

<script>
$(function () {
    // Counter karakter textarea
    $('#keterangan').on('input', function () {
        $('#char_count').text($(this).val().length);
    });
});
</script>

<script src="{{ asset('/js/billing-rawat-jalan-form.js?v=') . rand(1,9) }}"></script>