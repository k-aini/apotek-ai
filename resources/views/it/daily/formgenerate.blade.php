<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id_unit_barang" id="id_unit_barang" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Petugas</label>
                <select class="form-control" name="petugas" id="petugas">
                    @foreach($pegawai as $val)
                        <option value="{{$val->name}}">{{$val->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-3">
                <label for="image" class="form-label">TTD  <small>*</small></label>
                <input class="form-control" type="file" id="ttd" name="ttd" value="{{ isset($data['ttd']) ? $data['ttd'] : '' }}">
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
<script src="{{  asset('/js/it-daily-formgenerate.js?v=') . rand(1,9) }}"></script>