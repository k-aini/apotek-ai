<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id_jenis_barang" id="id_jenis_barang" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Jenis</label>
                <input type="text" class="form-control" name="nama_jenis_barang" id="nama_jenis_barang" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
            </div>
        </div>
    </div>
    <div class="col-sm-12">
            <div class="mb-3">
                <label for="formFile" class="form-label">File jenis barang</label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" required >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
    </div>
    <!-- <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Kategori </label>
                <select name="kategori" id="kategori" class="form-select " value="{{ isset($data['kat_id']) ? $data['kat_id'] : '' }}" required>
                </select>
            </div>
    </div> -->
   
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Golongan </label>
                <input type="hidden" name="golongan_hidden" id="golongan_hidden" value="{{ isset($data['gol_id']) ? $data['gol_id'] : '' }}">
                <select name="golongan" id="golongan" class="form-select" required></select>
            </div>
    </div>
    @if($user->group_id == 3 || $user->group_id == 4)
        <input type="hidden" name="unit_id" value="{{ $user->unit }}">

    @else
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Unit</label>
                <select name="unit_id" id="unit_id" class="form-select" required>
                    <option value="">-- Pilih Unit --</option>
                    <option value="5">Unit Aset</option>
                    <option value="6">Unit Logistik</option>
                </select>
            </div>
        </div>

    @endif
    

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script src="{{  asset('/js/barang-jenis-form.js?v=') . rand(1,9) }}"></script>
