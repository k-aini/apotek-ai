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
                <img class="img-preview img-fluid">
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" onchange="previewImages()">
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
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
function previewImages(){
    const image=document.querySelector('#image');
    const imgPreview= document.querySelector('.img-preview');
        imgPreview.style.display='block';
        const oFReader= new FileReader();
        oFReader.readAsDataURL(image.file[0]);
        oFReader.onload=function(oFREvent){
        imgPreview.src=oFREvent.target.result;
}
}
</script>