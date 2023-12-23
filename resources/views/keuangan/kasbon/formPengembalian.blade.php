<form name="form_bukti" id="form_bukti" enctype="multipart/form-data" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Di terima dari</label>
                <input type="text" class="form-control" name="diberikan" id="diberikan" value="RS.KS" required readonly/>
            </div>
        </div>
        
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Pengembalian</label>
                <input type="text" class="form-control calendar" name="tgl_kembali" id="tgl_acc" value="{{ isset($data['tgl_kembali']) ? $data['tgl_kembali'] : date('d-m-Y') }}" required />
            </div>
        </div>
        <div class="col-sm-9">
            <div class="form-group mb-3">
                <label class="form-label">Uraian -> jumlah</label>
                <input type="text" class="form-control" name="uraian" id="uraian"  required  value="{{ isset($data['uraian']) ? $data['uraian'] : '' }}">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah </label><small>(angka)</small>
                <input type="text" class="form-control money" name="jumlah_acc" id="jumlah_acc" value="{{ isset($data['jumlah_acc']) ? $data['jumlah_acc'] : '' }}" required readonly />
            </div>
        </div>
        <div class="col-sm-9">
            <div class="form-group mb-3">
                <label class="form-label">Keterangan -> Jumlah</label>
                <input type="text" class="form-control" name="ket_pakai" id="ket_pakai"  required  value="{{ isset($data['ket_pakai']) ? $data['ket_pakai'] : isset($data['keperluan']) }}"/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah </label><small>(angka)</small>
                <input type="text" class="form-control money" name="jumlah_pakai" id="jumlah_pakai" value="{{ isset($data['jumlah_pakai']) ? $data['jumlah_pakai'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-9">
            <div class="form-group mb-3">
                <label class="form-label">Kembalian -> Jumlah</label>
                <input type="text" class="form-control" name="cash_kembali" id="cash_kembali"  required  value="{{ isset($data['cash_kembali']) ? $data['cash_kembali'] : '' }}"/>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah </label><small>(angka)</small>
                <input type="text" class="form-control money" name="jumlah_kembali" id="jumlah_kembali" value="{{ isset($data['jumlah_kembali']) ? $data['jumlah_kembali'] : '' }}" required />
            </div>
        </div>
       
        
        <div class="col-sm-12">
            <div class="mb-3">
                <label for="image" class="form-label">Bukti nota<small style="background-color: red;">*maks 400MB</small></label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)" required >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
        </div>
        <div class="col-sm-12">
            <img id="image-preview1" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Diserahkan </label>
                <input type="text" class="form-control" name="diserahkan" id="diserahkan" value="{{ isset($data['diserahkan']) ? $data['diserahkan'] : $user }}" required readonly />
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
<script src="{{  asset('/js/kasbon-pengembalian-form.js?v=') . rand(1,9) }}"></script>
