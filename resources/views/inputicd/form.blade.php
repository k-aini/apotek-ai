<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">KODE</label>
                <input type="text" class="form-control" name="FMI9KODE" id="FMI9KODE" value="{{ isset($data['FMI9KODE']) ? $data['FMI9KODE'] : '' }}" required {{ isset($data['FMI9KODE']) ? 'readonly' : '' }} />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">KETERANGAN</label>
                <input type="text" class="form-control" name="FMI9KETERANGAN" id="FMI9KETERANGAN" value="{{ isset($data['FMI9KETERANGAN']) ? $data['FMI9KETERANGAN'] : '' }}" required />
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
<script src="{{  asset('/js/inputicd-form.js?v=') . rand(1,9) }}"></script>