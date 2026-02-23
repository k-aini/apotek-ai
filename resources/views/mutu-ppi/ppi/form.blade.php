<form name="form_baru" id="form_baru" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="mb-3">
                    <label class="form-label">Unit<small>(wajib)</small></label>
                        @if (Auth::user()->unit == 1||Auth::user()->unit == 70)
                    <select class="form-control" name="unit_id" id="unit_id">
                        <option value="">-- Pilih Unit --</option>
                    @foreach($unit as $val)
                        <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                    @endforeach
                </select>
                @else
                    <input type="hidden" class="form-control" name="unit_id" id="unit_id" value="{{ Auth::user()->unit }}" readonly required />
                    <input type="text" class="form-control" name="unit_nama" id="unit_nama" value="{{ Auth::user()->unit_name }}" readonly required />
                @endif
            </div>
        </div>
        <div class="col-sm-12 tindakan">
            <div class="form-group mb-3">
                <label class="form-label">Cari Tindakan</label>
                    <select name="tindakan_id" id="tindakan_id" class="form-select ">
                    </select>
                <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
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
         <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>

<script>
    var unit_id = "{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}";  
</script>
<script src="{{  asset('/js/ppi-formAdd.js?v=') . rand(1,9) }}"></script>