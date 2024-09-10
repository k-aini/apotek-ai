<form name="form_add" id="form_add" enctype="multipart/form-data" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kategori</label>
                @if($setgroup == 5 || $setgroup == 13)
                    <input type="hidden" class="form-control" name="kategori" id="kategori" value="1" required />
                    <input type="text" readonly class="form-control" name="kategori_show" id="kategori_show" value="Kantin" required />
                @elseif($setgroup == 24)
                    <input type="hidden" class="form-control" name="kategori" id="kategori" value="2" required />
                    <input type="text" readonly class="form-control" name="kategori_show" id="kategori_show" value="KS MART" required />
                @else
                <select class="form-control" name="kategori" id="kategori" required>
                    <option value="1">Kantin</option>
                    <option value="2">KS Mart</option>
                </select>
                @endif
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kategori makanan</label>
                <select class="form-control" name="kategorimakanan" id="kategorimakanan" required>
                    <option value="Food">Makanan</option>
                    <option value="Drink">Minuman</option>
                    <option value="Snack">Jajanan</option>
                    <option value="Other">Lainnya</option>
                </select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Satuan</label>
                <input type="text" class="form-control" name="satuan" id="satuan" value="{{ isset($data['satuan']) ? $data['satuan'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Status</label>
                <select class="form-control" name="status" id="status" required>
                    <option value="Y" {{ isset($data['status']) && $data['status'] == 'Y' ? 'selected' : '' }}>Ya</option>
                    <option value="T" {{ isset($data['status']) && $data['status'] == 'T' ? 'selected' : '' }}>Tidak</option>
                </select>
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Nama Makanan</label>
                <input type="text" class="form-control" name="namamakanan" id="namamakanan" value="{{ isset($data['namamakanan']) ? $data['namamakanan'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">HPP</label>
                <input type="text" class="form-control money" name="hpp" id="hpp" value="{{ isset($data['hpp']) ? $data['hpp'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Harga Jual</label>
                <input type="text" class="form-control money" name="harga_jual" id="harga_jual" value="{{ isset($data['harga_jual']) ? $data['harga_jual'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="mb-3">
                <label for="image" class="form-label">Foto Makanan <small style="color: red;">*Wajib</small></label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="gambar" name="gambar"value="{{ isset($data['gambar']) ? $data['gambar'] : '' }}" onchange="previewImage(this)"  >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
        </div>

        <div class="col-sm-12">
            <img id="image-preview2" 
                 src="{{ isset($data['gambar']) ? 'data:image/jpeg;base64,' . $data['gambar'] : '' }}" 
                 alt="Preview Image" 
                 style="height: 5cm; width: 5cm; {{ isset($data['gambar']) ? '' : 'display: none;' }}">
        </div>

        {{-- <div class="col-sm-12">
            <img id="image-preview2" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
        </div> --}}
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
<script src="{{  asset('/js/menujual-form.js?v=') . rand(1,9) }}"></script>