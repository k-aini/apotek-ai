<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Sosial</label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="mb-3">
            <label for="image" class="form-label">Gambar Permintaan Sosial <small>*optional</small></label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)"  >
                    @error('image')
                        <div class="invalid-feedback">
                            {{$masage}}
                        <div>
                    @enderror
        </div>
    </div>

    <div class="col-sm-12">
        <img id="image-preview1" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
    </div>
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">PIC</label>
                <input type="text" class="form-control" name="pic" id="pic" value="{{ isset($data['pic']) ? $data['pic'] : $pic }}" required readonly />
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
<script src="{{  asset('/js/sosial-master-form.js?v=') . rand(1,9) }}"></script>
