<form name="form_keuangan" id="form_keuangan" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Di terima dari</label>
                <input type="text" class="form-control" name="diberikan" id="diberikan" value="{{ isset($data['diberikan']) ? $data['diberikan'] : 'RS.KS' }}" required readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Untuk Unit</label>
                <input type="text" class="form-control" name="untuk" id="untuk" value="{{ isset($data->unit['nama']) ? $data->unit['nama'] : '' }}" required readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal acc</label>
                <input type="text" class="form-control calendar" name="tgl_acc" id="tgl_acc" value="{{ isset($data['tgl_penerimaan']) ? $data['tgl_penerimaan'] : date('d-m-Y') }}" required />
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah Perngajuan</label><small>(angka)</small>
                <input type="text" class="form-control money" name="jumlah" id="jumlah" value="{{ isset($data['jumlah']) ? $data['jumlah'] : '' }}" required readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">PIC </label>
                <input type="text" class="form-control" name="pemohon" id="pemohon" value="{{ isset($data['pemohon']) ? $data['pemohon'] : '' }}" required readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah Acc</label><small>(angka)</small>
                <input type="text" class="form-control money" name="jumlah_acc" id="jumlah_acc" value="{{ isset($data['jumlah_acc']) ? $data['jumlah_acc'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Keperluan</label>
                <textarea type="text" class="form-control" name="keperluan" id="keperluan"  required readonly >{{ isset($data['keperluan']) ? $data['keperluan'] : '' }}</textarea>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Disetujui</label>
                <input type="text" class="form-control" name="disetujui" id="disetujui" value="{{ isset($data['disetujui']) ? $data['disetujui'] : $user }}" required readonly />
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
<script src="{{  asset('/js/kasbon-Keuangan-form.js?v=') . rand(1,9) }}"></script>
