<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="brgId" id="brgId" value="{{ isset($data['brgId']) ? $data['brgId'] : '' }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kategori</label>
                <select name="brgKat" id="brgKat" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Golongan</label>
                <select name="brgGol" id="brgGol" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Jenis</label>
                <select name="brgJenis" id="brgJenis" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Unit</label>
                <select name="brgUnit" id="brgUnit" class="form-select "></select>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal terima</label>
                <input type="date" class="form-control" name="brgTanggalTerima" id="brgTanggalTerima" value="{{ isset($data['brgTanggalTerima']) ? $data['brgTanggalTerima'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" name="brgNama" id="brgNama" value="{{ isset($data['brgNama']) ? $data['brgNama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Merk</label>
                <input type="text" class="form-control" name="brgMerk" id="brgMerk" value="{{ isset($data['brgMerk']) ? $data['brgMerk'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" class="form-control" name="brgTipe" id="brgTipe" value="{{ isset($data['brgTipe']) ? $data['brgTipe'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Serial Number</label>
                <input type="text" class="form-control" name="brgSN" id="brgSN" value="{{ isset($data['brgSN']) ? $data['brgSN'] : '' }}" required onkeyup="addkodebrg(this.value)"/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Garansi (Bulan)</label>
                <input type="number" class="form-control" name="brgGaransi" id="brgGaransi" value="{{ isset($data['brgGaransi']) ? $data['brgGaransi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Harga</label>
                <input type="text" class="form-control money" name="brgHarga" id="brgHarga" value="{{ isset($data['brgHarga']) ? $data['brgHarga'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Masa Pakai</label>
                <input type="number" class="form-control" name="brgMasaSusut" id="brgMasaSusut" value="{{ isset($data['brgMasaSusut']) ? $data['brgMasaSusut'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Supplier</label>
                <select name="brgSupp" id="brgSupp" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" readonly class="form-control" name="brgKode" id="brgKode" value="{{ isset($data['brgKode']) ? $data['brgKode'] : '' }}" required />
            </div>
        </div>
    </div>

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
<script src="{{ asset('/js/inputaset-form.js?v=') . rand(1,9) }}"></script>