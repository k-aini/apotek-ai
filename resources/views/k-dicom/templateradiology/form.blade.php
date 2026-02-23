<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['idTemp']) ? $data['idTemp'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">NAMA TEMPLATE</label>
                <input type="text" class="form-control" name="nmTemplate" id="nmTemplate" value="{{ isset($data['nmTemplate']) ? $data['nmTemplate'] : '' }}" @if($editable == 0) readonly @endif  />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Template</label> 
                <textarea rows="10" name="template" id="template" class="form-control" placeholder="BACAAN RADIOLOGI" @if($editable == 0) readonly @endif>{{ isset($data['template']) ? $data['template'] : '' }}</textarea>
            </div>
        </div>
    </div>
    <br>
    @if($editable == 1)
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
    @endif
</form>
<script src="{{  asset('/js/templateradiology-form.js?v=') . rand(1,9) }}"></script>