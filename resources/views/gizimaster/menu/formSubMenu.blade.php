<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="gizimenu_id" id="gizimenu_id" value="{{ isset($gizimenu_id) ? $gizimenu_id : '' }}">
    <input type="hidden" name="id" id="id" value="">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3"> 
                <label class="form-label">Nama Bahan</label> 
                <select name="gizibahan" id="gizibahan" class="form-select " required>
                <input type="hidden" id="nama" name="nama" >
                <input type="hidden" id="gizibahan_id" name="gizibahan_id" >
                <input type="hidden" id="bahan_id" name="bahan_id" >
                </select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Satuan</label>
                <select class="form-control" name="satuan" id="satuan">
                    @foreach($satuan as $val)
                    <option value="{{$val->id}}" {{ isset($data['satuan']) && $data['satuan']==$val->id ? 'selected' : '' }}>{{$val->satuan}}</option>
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
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
        <button type="button" class="btn btn-light btn-refresh-detail">Refresh</button>
    </div>
</form>

<div class="table-responsive mt-3">
    <table id="tableDetail" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th style="text-align: center;">Nama Bahan</th>
                <th style="text-align: center;">Kode Bahan</th>
                <th style="text-align: center;">Jumlah</th>
                <th style="text-align: center;">Satuan</th>
                <th style="width: 90px;text-align: center;">Status</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead> 
        <tfoot>
            <tr>
                <th>Kode Bahan</th>
                <th>Nama Bahan</th>
                <th>Kode Bahan</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Status</th>
                <th>ID</th>
            </tr>
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    var gizibahan = "{{ isset($data['gizibahan']) ? $data['gizibahan'] : '' }}";
</script>
<script src="{{  asset('/js/gizi-form-submenu.js?v=') . rand(1,9) }}"></script>