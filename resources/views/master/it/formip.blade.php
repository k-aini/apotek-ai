<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['brgId']) ? $data['brgId'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">SN</label>
                <input type="text" class="form-control" name="sn" id="sn" value="{{ isset($data['brgSN']) ? $data['brgSN'] : '' }}" required readonly />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">IP</label>
                <input type="text" class="form-control" name="ip" id="ip" value="{{ isset($data['ip']) ? $data['ip'] : '' }}" required />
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
<script src="{{  asset('/js/it-ip-form.js?v=') . rand(1,9) }}"></script>
