<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id_jenis_barang" id="id_jenis_barang" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Jenis</label>
                <input type="text" class="form-control" name="nama_jenis_barang" id="nama_jenis_barang" value="{{ isset($data['jenis']) ? $data['jenis'] : '' }}" required />
            </div>
        </div>
    </div>
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Kategori </label>
                <select name="kategori" id="kategori" class="form-select ">
                </select>
            </div>
    </div>
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Golongan </label>
                <select name="golongan" id="golongan" class="form-select ">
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
<script src="{{ asset('/js/barang-jenis-form.js?v=') . rand(1,9) }}"></script>
<script>
    var kategori = "{{ isset($data['kategori']) ? $data['kategori'] : '' }}";
</script>
<script>
    var kategori = "{{ isset($data['golongan']) ? $data['golongan'] : '' }}";
</script>