<form name="form_add_rak" id="form_add_rak" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id_rak" id="id_rak" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Keterangan</label>
                <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="status" id="status" class="form-control ">
                    @foreach($stat as $val)
                    <option value="{{$val}}" {{(isset($data['status']) && $val == $data['status']) ? 'selected' : ''}}>{{$val}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-rak">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script src="{{  asset('/js/barang-satuan-form.js?v=') . rand(1,9) }}"></script>