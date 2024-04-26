<form name="form_formula" id="form_formula" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="formula_id" id="formula_id" value="{{ isset($formula_id) ? $formula_id : '' }}">
    <input type="hidden" name="id" id="id" value=""> 
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label>Nama</label>
                <div class="form-line">
                    <select class="form-control" name="bahan_id" id="bahan_id">
                    <input type="hidden" name="bahan_nama" id="bahan_nama" value="{{ isset($data['bahan_nama']) ? $data['bahan_nama'] : '' }}">
                    <input type="hidden" name="bahan_id1" id="bahan_id1" value="{{ isset($data['bahan_id']) ? $data['bahan_id'] : '' }}">
                    </select>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah Takaran <small>*dalam satuan terkecil</small></label>
                <input type="number" class="form-control" name="takaran" id="takaran" value="{{ isset($data['takaran']) ? $data['takaran'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Satuan</label>
                    <select class="form-control" name="satuan" id="satuan">
                        @foreach($satuan as $val)
                        <option value="{{$val}}" {{ isset($data['satuan']) && $data['satuan']==$val ? 'selected' : '' }}>{{$val}}</option>
                        @endforeach
                    </select>
            </div>
        </div>
        <div class="col-sm-12"> 
            <div class="form-group mb-3">
                <label class="form-label">Status</label>
                <select class="form-control" name="stat" id="stat">
                    @foreach($stat as $val)
                    <option value="{{$val}}" {{ isset($data['stat']) && $data['stat']==$val ? 'selected' : '' }}>{{$val}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Keterangan</label>
                <textarea rows="3" name="keterangan" id="keterangan" class="form-control " ></textarea>
            </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-formula">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
        <button type="button" class="btn btn-light btn-refresh-detail-formula">Refresh</button>
    </div>
</form>

<div class="table-responsive mt-3">
    <table id="tableDetailFormula" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th>Kode Formula</th>
                <th>Nama Formula</th>
                <th style="text-align: center;">Nama</th>
                <th>Takaran</th>
                <th>Satuan</th>
                <th>Keretangan</th>
                <th style="width: 90px;text-align: center;">Status</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead> 
        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Kode Formula</th>
                <th>Nama Formula</th>
                <th>Nama</th>
                <th>Takaran</th>
                <th>Satuan</th>
                <th>Keretangan</th>
                <th>Status</th>
                <th>ID</th>
            </tr>
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    var bahan_id = "{{ isset($data['bahan_id']) ? $data['bahan_id'] : '' }}";
</script>
<script src="{{  asset('/js/linen-formula-submenu.js?v=') . rand(1,9) }}"></script>