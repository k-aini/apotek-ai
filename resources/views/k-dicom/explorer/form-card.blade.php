<form name="form_baca" id="form_baca" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="idBaca" id="idBaca" value="{{ $data['TEMP_ID'] }}">
    <input type="hidden" name="uid" id="uid" value="{{ $data['TEMP_STUDL'] }}">
    <input type="hidden" name="idPat" id="idPat" value="{{ $data['TEMP_RM'] }}">
    <input type="hidden" name="dtStud" id="dtStud" value="{{ date('Y-m-d', strtotime($data['TEMP_TGL_STUD'])) }}">

    <div class="text-center profile-details">
        @php
            $patientName = $data['TEMP_NAMA'];
            $cleanedName = preg_replace('/[^a-zA-Z]/', ' ', $patientName);
            $cleanedName = preg_replace('/\s+/', ' ', $cleanedName);
            $cleanedName = trim($cleanedName);
        @endphp
        <h5>{{ $cleanedName }}</h5>
        <h6>{{ $data['TEMP_RM'] }}</h6>
        <p class="status">{!! isset($data_bill['MRHNO_TRANSAKSI']) ? '<strong>TERBACA</strong>' : '' !!}</p>
    </div>

    <div class="row">
        <div class="col-sm-8">
            <div class="form-group mb-4">
                <label class="form-label">Pilih Nomor Transaksi</label>
                <select name="notrans_show" id="notrans_show" class="form-select" @if(isset($data_bill['MRHNO_TRANSAKSI'])) disabled @endif></select>
            </div>
        </div>
        <div class="col-sm-1">
            <div class="form-group mb-4">
                <label class="form-label">ID</label>
                <input type="text" class="form-control" name="orderidBill" id="orderidBill" readonly value="{{ isset($data_bill['MRHNOMER']) ? $data_bill['MRHNOMER'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-4">
                <label class="form-label">STONE</label><br>
                <button type="button" class="btn btn-outline-secondary btn-sm btn-stone"><i class="icofont icofont-eye-alt"></i></button>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">TRANSAKSI</label>
                <input type="text" class="form-control" name="transBill" id="transBill" readonly value="{{ isset($data_bill['MRHNO_TRANSAKSI']) ? $data_bill['MRHNO_TRANSAKSI'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">TANGGAL</label>
                <input type="text" class="form-control" name="tglBill" id="tglBill" readonly value="{{ isset($data_bill['MRHTGL_MASUK']) ? date('Y-m-d', strtotime($data_bill['MRHTGL_MASUK'])) : '' }}" />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">UNIT</label>
                <input type="text" class="form-control" name="unitBill" id="unitBill" readonly value="{{ isset($data_bill['MRHKD_UNIT']) ? $data_bill['MRHKD_UNIT'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">PRODUK</label>
                <input type="text" class="form-control" name="kdProdBill" id="kdProdBill" readonly value="{{ isset($data_bill['MRHKD_PRODUK']) ? $data_bill['MRHKD_PRODUK'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">TIPE PEMERIKSAAN</label>
                <input type="text" class="form-control" name="TIPE" id="TIPE" readonly />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-4">
                <label class="form-label">DIAGNOSA</label>
                <textarea rows="4" name="DIAGNOSA" id="DIAGNOSA" class="form-control" placeholder="DIAGNOSA ERM">{{ isset($data['diag']) ? $data['diag'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-4">
                <label class="form-label">Pilih Template</label> 
                <input type="hidden" id="temphidden" name="temphidden">
                <select name="tempPil" id="tempPil" class="form-select" ></select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-4">
                <label class="form-label">BACAAN</label>
                <textarea rows="10" name="template" id="template" class="form-control" placeholder="BACAAN RADIOLOGI">{{ isset($data_bill['MRHHASIL']) ? $data_bill['MRHHASIL'] : '' }}</textarea>
            </div>
        </div>
    </div>

    <br>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
        <button type="button" class="btn btn-danger btn-sm btn-batalbaca">
            Batal Baca
        </button>
    </div>
</form>

<script src="{{  asset('/js/explore-form-card.js?v=') . rand(1,99) }}"></script>