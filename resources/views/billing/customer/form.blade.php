<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{ $url }}">
    @csrf
    <input type="hidden" name="CUSID" id="CUSID" value="{{ isset($data->CUSID) ? $data->CUSID : '' }}">

    <div class="row">

        {{-- ID Customer --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">ID Customer <span class="text-danger">*</span></label>
                <input type="text"
                    class="form-control text-uppercase"
                    name="CUSID_input"
                    id="CUSID_input"
                    value="{{ isset($data->CUSID) ? $data->CUSID : '' }}"
                    maxlength="20"
                    {{ isset($data->CUSID) ? 'readonly' : 'required' }} />
                <small class="text-muted">Maks. 20 karakter</small>
            </div>
        </div>

        {{-- Nama --}}
        <div class="col-sm-8">
            <div class="form-group mb-3">
                <label class="form-label">Nama Customer <span class="text-danger">*</span></label>
                <input type="text"
                    class="form-control"
                    name="NAME"
                    id="NAME"
                    value="{{ isset($data->NAME) ? $data->NAME : '' }}"
                    maxlength="100"
                    required />
            </div>
        </div>

        {{-- Alamat 1 --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Alamat 1</label>
                <input type="text"
                    class="form-control"
                    name="ADDRESS1"
                    id="ADDRESS1"
                    value="{{ isset($data->ADDRESS1) ? $data->ADDRESS1 : '' }}"
                    maxlength="200" />
            </div>
        </div>

        {{-- Alamat 2 --}}
        <div class="col-sm-8">
            <div class="form-group mb-3">
                <label class="form-label">Alamat 2</label>
                <input type="text"
                    class="form-control"
                    name="ADDRESS2"
                    id="ADDRESS2"
                    value="{{ isset($data->ADDRESS2) ? $data->ADDRESS2 : '' }}"
                    maxlength="200" />
            </div>
        </div>

        {{-- Kode Pos --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Kode Pos</label>
                <input type="text"
                    class="form-control"
                    name="POSTC"
                    id="POSTC"
                    value="{{ isset($data->POSTC) ? $data->POSTC : '' }}"
                    maxlength="10" />
            </div>
        </div>

        {{-- Telepon --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Telepon</label>
                <input type="text"
                    class="form-control"
                    name="TELP"
                    id="TELP"
                    value="{{ isset($data->TELP) ? $data->TELP : '' }}"
                    maxlength="30" />
            </div>
        </div>

        {{-- Fax --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Fax</label>
                <input type="text"
                    class="form-control"
                    name="FAX"
                    id="FAX"
                    value="{{ isset($data->FAX) ? $data->FAX : '' }}"
                    maxlength="30" />
            </div>
        </div>

        {{-- Contact Person --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Contact Person</label>
                <input type="text"
                    class="form-control"
                    name="CONTACT"
                    id="CONTACT"
                    value="{{ isset($data->CONTACT) ? $data->CONTACT : '' }}"
                    maxlength="100" />
            </div>
        </div>

        {{-- NPWP --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">NPWP</label>
                <input type="text"
                    class="form-control"
                    name="NPWP"
                    id="NPWP"
                    value="{{ isset($data->NPWP) ? $data->NPWP : '' }}"
                    maxlength="30" />
            </div>
        </div>

        {{-- Kelompok --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Kelompok Customer</label>
                <select class="form-control" name="KELOMPOK_ID" id="KELOMPOK_ID">
                    <option value="">-- Pilih Kelompok --</option>
                    @foreach($kelompok as $kel)
                        <option value="{{ $kel->FMKCUST_ID }}"
                            {{ isset($data->KELOMPOK_ID) && (string)$data->KELOMPOK_ID === (string)$kel->FMKCUST_ID ? 'selected' : '' }}>
                             {{ $kel->FMKCUST_ID }} | {{ $kel->FMKCUSTN }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Diskon Reward --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Diskon Reward (%)</label>
                <input type="number"
                    class="form-control"
                    name="DISCREWARD"
                    id="DISCREWARD"
                    value="{{ isset($data->DISCREWARD) ? $data->DISCREWARD : 0 }}"
                    min="0"
                    max="100"
                    step="0.01" />
            </div>
        </div>

        {{-- Limit --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Limit Kredit (Rp)</label>
                <input type="number"
                    class="form-control"
                    name="LIMIT"
                    id="LIMIT"
                    value="{{ isset($data->LIMIT) ? $data->LIMIT : 0 }}"
                    min="0"
                    step="1000" />
            </div>
        </div>

        {{-- Status Aktif --}}
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-control" name="AKTIF" id="AKTIF" required>
                    @foreach($aktif as $val => $label)
                        <option value="{{ $val }}"
                            {{ isset($data->AKTIF) && $data->AKTIF == $val ? 'selected' : (!isset($data) && $val == 1 ? 'selected' : '') }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

    </div>{{-- end row --}}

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('/js/billing-customer-form.js?v=') . rand(1,9) }}"></script>