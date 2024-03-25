<form name="form_bahan" id="form_bahan" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="bahan_id" id="bahan_id" value="{{ isset($bahan_id) ? $bahan_id : '' }}">
    <input type="hidden" name="id" id="id" value="">
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="bahan_nama_sub" id="bahan_nama_sub" value="{{ isset($data['bahan_nama_sub']) ? $data['bahan_nama_sub'] : '' }}" required />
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
                <textarea rows="3" name="keterangan" id="keterangan" class="form-control " required></textarea>
            </div>
            </div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-bahan">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
        <button type="button" class="btn btn-light btn-refresh-detail-bahan">Refresh</button>
    </div>
</form>

<div class="table-responsive mt-3">
    <table id="tableDetailBahan" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th>Kode Bahan</th>
                <th>Nama Bahan</th>
                <th style="text-align: center;">Nama</th>
                <th>Keretangan</th>
                <th style="width: 90px;text-align: center;">Status</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead> 
        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Kode Bahan</th>
                <th>Nama Bahan</th>
                <th>Nama</th>
                <th>Keretangan</th>
                <th>Status</th>
                <th>ID</th>
            </tr>
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>


<script src="{{  asset('/js/linen-jenis-submenu.js?v=') . rand(1,9) }}"></script>