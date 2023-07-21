<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" name="keterangan" id="keterangan" value="{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}" required />
            </div>
        </div>
    </div>
    <div class="col-sm-12"> 
            <div class="mb-3">
                <label for="formFile" class="form-label">Foto surat Izin</label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['suket']) ? $data['suket'] : '' }}" accept=".jpg, .jpeg, .png" max="10000" >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
    </div>
    <div class="alert alert-info">
                    <strong>Informasi :</strong>
                    Contoh bukti max:10Mb
                    <br>
                    Surat keterangan sakit dari dokter berupa foto.
                    <br>
                    Diharuskan memasukkan bukti dengan format gambar 
                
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
<script src="{{  asset('/js/absen-izin-form.js?v=') . rand(1,9) }}"></script>

