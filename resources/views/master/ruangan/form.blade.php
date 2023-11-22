<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id_ruangan" id="id_ruangan" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="editdata" id="editdata" value="{{ isset($editdata) ? $editdata : '' }}">
    <input type="hidden" name="editable" id="editable" value="{{ isset($editable) ? $editable : 0 }}">
    <div class="row">
    <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">kode Unit </label>
                <input type="hidden" name="unit_hidden" id="unit_hidden" value="{{ isset($data['unit_id']) ? $data['unit_id'] : $unit }}">
                @if($editable == 1)
                <select name="unit" id="unit" class="form-select " required >
                @else
                <select name="unit" id="unit" class="form-select " disabled >
                @endif
                </select>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Ruangan</label>
                <input type="text" class="form-control" name="nama_ruangan" id="nama_ruangan" value="{{ isset($data['nama']) ? $data['nama'] : '' }}" required />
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
<script src="{{  asset('/js/ruangan-form.js?v=') . rand(1,9) }}"></script>
<script>
    var unit = "{{ isset($data['unit']) ? $data['unit'] : '' }}";
</script>