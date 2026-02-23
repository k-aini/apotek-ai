<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Menu </label>
                <input type="text" class="form-control" name="nama_menu" id="nama_menu" value="{{ isset($data['nama_menu']) ? $data['nama_menu'] : '' }}" required readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Penilai</label>
                <input type="text" class="form-control" name="Penilai" id="Penilai" value="{{ Auth::user()->name }}" required readonly />
                <input type="hidden" class="form-control" name="pegawai" id="pegawai" value="{{ Auth::user()->pegawai_id }}" required  />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Penilaian</label>
                    <textarea rows="3" class="form-control" name="penilaian" id="penilaian" required>{{ isset($datadetail['penilaian']) ? $datadetail['penilaian'] : '' }}</textarea>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Note</label>
                    <textarea rows="3" class="form-control" name="note" id="note">{{ isset($datadetail['note']) ? $datadetail['note'] : '' }}</textarea>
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
<script src="{{  asset('/js/gizi-tester-form.js?v=') . rand(1,9) }}"></script>