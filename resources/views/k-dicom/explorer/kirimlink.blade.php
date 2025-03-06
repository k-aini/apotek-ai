<form name="form_kirim" id="form_kirim" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="ID_PACS" id="ID_PACS" value="{{ isset($data['TEMP_ID']) ? $data['TEMP_ID'] : '' }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">PX </label>
                <input type="text" class="form-control" name="PATIENTN" id="PATIENTN" value="{{ $data['TEMP_NAMA'] }}"  readonly/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">STUDY </label>
                <input type="text" class="form-control" name="STUDN" id="STUDN" value="{{ $data['TEMP_STUDD'] }}"  readonly/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">NORM </label>
                <input type="text" class="form-control" name="NORM" id="NORM" value="{{ $data['TEMP_RM'] }}"  readonly/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">TGL STUDY </label>
                <input type="text" class="form-control" name="TGL_STUD" id="TGL_STUD" value="{{ date('Y-m-d', strtotime($data['TEMP_TGL_STUD'])) }}"  readonly/>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">NO TRANSAKSI </label>
                <select class="form-control no_transaksi" name="NO_TRANSAKSI" id="NO_TRANSAKSI"></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">KODE PRODUK </label>
                <input type="text" class="form-control" name="KD_PRODUK" id="KD_PRODUK" readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">PRODUK </label>
                <input type="text" class="form-control" name="PRODUKN" id="PRODUKN" readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">ID STUD </label>
                <input type="hidden" class="form-control" name="TRANS" id="TRANS" />
                <input type="text" class="form-control" name="ID_STUD" id="ID_STUD" value="{{ $data['TEMP_STUD'] }}"  readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">ID STUD LONG </label>
                <input type="text" class="form-control" name="ID_STUDLONG" id="ID_STUDLONG" value="{{ $data['TEMP_STUDL'] }}"  readonly/>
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
    </div>
</form>
<script src="{{  asset('/js/explorer-kirimlink.js?v=') . rand(1,99) }}"></script>