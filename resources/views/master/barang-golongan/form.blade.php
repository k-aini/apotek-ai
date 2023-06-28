<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id_golongan_barang" id="id_golongan_barang" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Golongan</label>
                <input type="text" class="form-control" name="nama_golongan_barang" id="nama_golongan_barang" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
            </div>
        </div>
    </div>
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Kategori <small>(wajib)</small></label>
                <select name="kategori" id="kategori" class="form-select " value="{{ isset($data['kat_id']) ? $data['kat_id'] : '' }}" required>
                </select>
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
<script src="{{ secure_asset('/js/barang-golongan-form.js?v=') . rand(1,9) }}"></script> 
<script>
    var kategori = "{{ isset($data['kategori']) ? $data['kategori'] : '' }}";
</script>