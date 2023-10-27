<form name="form_uploadata" id="form_uploadata" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">TOKEN</label>
                <input type="text" readonly class="form-control" name="onetoken" id="onetoken" value="{{$rand}}" required />
                <a onclick="copydata()" style="color:red;font-size:20px;"><i class="icon-clipboard"></i></a>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Upload File</label>
                <input type="file" class="form-control" name="filedicom" id="filedicom" required />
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
<script src="{{  asset('/js/dicomtojpg-form.js?v=') . rand(1,9) }}"></script>