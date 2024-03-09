<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Sosial</label>
                <select class="form-control" name="sosial_id" id="sosial_id" >
                    @foreach($sosial as $val)
                    <option value="{{$val->id}}" {{ isset($data['nama']) && $data['nama']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                    @endforeach
                </select>
                
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Unit</label>
                <select class="form-control" name="unit_id" id="unit_id" reqiured></select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah</label>
                    <input type="text" class="form-control money" name="jumlah" id="jumlah" value="{{ isset($data['jumlah']) ? $data['jumlah'] : '' }}" required />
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
<script src="{{  asset('/js/sosial-detail-form.js?v=') . rand(1,9) }}"></script>