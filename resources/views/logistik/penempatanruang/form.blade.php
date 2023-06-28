<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="lbId" id="lbId" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="editdata" id="editdata" value="{{$editdata}}">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Unit</label>
                <input type="hidden" id="lbUnit_hidden" name="lbUnit_hidden" value="{{ isset($data['unitTujuan']) ? $data['unitTujuan'] : '' }}">
                <select name="lbUnit" id="lbUnit" class="form-select " disabled></select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Ruangan</label>
                <input type="hidden" id="lbRuanganNama" name="lbRuanganNama" value="{{ isset($data['lbRuanganNama']) ? $data['lbRuanganNama'] : '' }}">
                <input type="hidden" id="lbRuangan_hidden" name="lbRuangan_hidden" value="{{ isset($data['ruangan']) ? $data['ruangan'] : '' }}">
                <select name="lbRuangan" id="lbRuangan" class="form-select " required></select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah</label>
                <input type="hidden" id="harga_hidden" name="harga_hidden" value="{{ isset($data['brgHarga']) ? $data['brgHarga'] : '' }}">
                <input type="hidden" id="qty_hidden" name="qty_hidden" value="{{ isset($data['qty']) ? $data['qty'] : '' }}">
                <input type="text" id="qty" class="form-control" name="qty" value="" required onkeyup="addharga(this.value)">
                <input type="hidden" id="harga" name="harga" >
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
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{ secure_asset('/js/penempatanlogistik-form.js?v=') . rand(1,9) }}"></script>