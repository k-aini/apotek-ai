<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Di berikan Kepada</label>
                <input type="text" class="form-control" name="diberikan" id="diberikan" value="{{ isset($data['diberikan']) ? $data['diberikan'] : 'KEUANGAN' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal</label>
                <input type="text" class="form-control calendar" name="tgl_kasbon" id="tgl_kasbon" value="{{ isset($data['tgl_kasbon']) ? $data['tgl_kasbon'] : date('d-m-Y') }}" required />
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Uang Sejumlah</label><small>angka</small>
                <input type="text" class="form-control money" name="jumlah" id="jumlah" value="{{ isset($data['jumlah']) ? $data['jumlah'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Keperluan</label>
                <input type="text" class="form-control" name="keperluan" id="keperluan" value="{{ isset($data['keperluan']) ? $data['keperluan'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Pemohon</label>
                <input type="text" class="form-control" name="pemohon" id="pemohon" value="{{ isset($data['pemohon']) ? $data['pemohon'] : $user }}" required />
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
<script src="{{  asset('/js/kasbon-form.js?v=') . rand(1,9) }}"></script>
