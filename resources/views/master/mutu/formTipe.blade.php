<form name="form_tipe" id="form_tipe" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Tipe MUTU </label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Status</label>
                <select class="form-control" name="stat" id="stat">
                    @foreach($stat as $val)
                    <option value="{{$val}}" {{ isset($data['status']) && $data['status']==$val ? 'selected' : '' }}>{{$val}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-tipe">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script src="{{  asset('/js/mutu-tipe-form.js?v=') . rand(1,9) }}"></script>