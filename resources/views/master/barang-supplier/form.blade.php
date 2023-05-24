<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id_supplier_barang" id="id_supplier_barang" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text" class="form-control" name="nama_supplier_barang" id="nama_supplier_barang" value="{{ isset($data['supplier']) ? $data['supplier'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">No Tlp Supplier</label>
                <input type="text" class="form-control" name="no_supplier" id="no_supplier" value="{{ isset($data['no_supplier']) ? $data['no_supplier'] : '' }}"/>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Alamat Supplier</label>
                <textarea rows="3" class="form-control" name="alamat" id="alamat">{{ isset($data['alamat']) ? $data['alamat'] : '' }}</textarea>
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
<script src="{{ asset('/js/barang-supplier-form.js?v=') . rand(1,9) }}"></script>