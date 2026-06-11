<form name="form_ubah_tanggal" id="form_ubah_tanggal" autocomplete="off" method="POST"
    action="{{ url('/billing-rawat-jalan/updateTanggal') }}">
    @csrf

    <input type="hidden" name="no_transaksi" value="{{ $no_transaksi }}">

    {{-- ------------------------------------------------------------------- --}}
    {{-- KUNJUNGANPASIEN --}}
    {{-- ------------------------------------------------------------------- --}}
    <div class="mb-2">
        <small class="text-uppercase text-muted fw-bold" style="letter-spacing:.05em;">
            <i class="fa fa-hospital-o"></i> KUNJUNGANPASIEN
        </small>
    </div>

    <div class="row">

        {{-- No. Transaksi --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">No. Transaksi</label>
                <input type="text" class="form-control" value="{{ $no_transaksi }}" readonly />
            </div>
        </div>

        {{-- Tanggal Periksa --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tgl Periksa <span class="text-danger">*</span></label>
                <input type="date"
                    class="form-control"
                    name="tgl_periksa"
                    id="tgl_periksa"
                    value="{{ isset($kunjungan->KPTGL_PERIKSA) ? \Carbon\Carbon::parse($kunjungan->KPTGL_PERIKSA)->format('Y-m-d') : '' }}"
                    required />
            </div>
        </div>

        {{-- Jam Masuk --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Jam Masuk <span class="text-danger">*</span></label>
                <input type="time"
                    class="form-control"
                    name="jam_masuk"
                    id="jam_masuk"
                    value="{{ isset($kunjungan->KPJAM_MASUK) ? \Carbon\Carbon::parse($kunjungan->KPJAM_MASUK)->format('H:i') : '' }}"
                    required />
                <small class="text-muted">
                    Data asli:
                    <code>{{ isset($kunjungan->KPJAM_MASUK) ? $kunjungan->KPJAM_MASUK : '-' }}</code>
                </small>
            </div>
        </div>

    </div>

    {{-- ------------------------------------------------------------------- --}}
    {{-- TRANSAKSIPASIEN --}}
    {{-- ------------------------------------------------------------------- --}}
    <hr class="my-2">
    <div class="mb-2 d-flex align-items-center gap-2">
        <small class="text-uppercase text-muted fw-bold" style="letter-spacing:.05em;">
            <i class="fa fa-file-text-o"></i> TRANSAKSIPASIEN
        </small>
        @if(!$transaksi)
            <span class="badge badge-secondary">Belum ada data</span>
        @endif
    </div>

    <div class="row">

        {{-- Tanggal Transaksi --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tgl Transaksi</label>
                <input type="date"
                    class="form-control {{ !$transaksi ? 'bg-light' : '' }}"
                    name="tgl_transaksi"
                    id="tgl_transaksi"
                    value="{{ isset($transaksi->FTTGL_TRANSAKSI) ? \Carbon\Carbon::parse($transaksi->FTTGL_TRANSAKSI)->format('Y-m-d') : '' }}"
                    {{ !$transaksi ? 'disabled' : '' }} />
            </div>
        </div>

        {{-- USERRS --}}
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">User RS</label>
                <input type="text"
                    class="form-control {{ !$transaksi ? 'bg-light' : '' }}"
                    name="userrs"
                    id="userrs"
                    value="{{ $transaksi->USERRS ?? '' }}"
                    maxlength="50"
                    {{ !$transaksi ? 'disabled' : '' }} />
            </div>
        </div>

        {{-- UPDATERS --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Updaters</label>
                <input type="text"
                    class="form-control {{ !$transaksi ? 'bg-light' : '' }}"
                    name="updaters"
                    id="updaters"
                    value="{{ $transaksi->UPDATERS ?? '' }}"
                    maxlength="50"
                    {{ !$transaksi ? 'disabled' : '' }} />
            </div>
        </div>

        @if(!$transaksi)
        <div class="col-sm-12">
            <div class="alert alert-warning py-2 mb-3">
                <small>
                    <i class="fa fa-info-circle"></i>
                    Data TRANSAKSIPASIEN tidak ditemukan untuk transaksi ini.
                    Field di atas tidak akan diupdate.
                </small>
            </div>
        </div>
        @endif

    </div>

    <hr>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>

<script src="{{ asset('/js/billing-rawat-jalan-form.js?v=') . rand(1,9) }}"></script>