<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="jenis_id" id="jenis_id" value="{{ isset($jenis_id) ? $jenis_id : '' }}">
    <input type="hidden" name="id" id="id" value="">
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="jenis_nama_sub" id="jenis_nama_sub" value="{{ isset($data['jenis_nama_sub']) ? $data['jenis_nama_sub'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Ukuran</label>
                <input type="text" class="form-control" name="ukuran" id="ukuran" value="{{ isset($data['ukuran']) ? $data['ukuran'] : '' }}" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Golongan</label>
                <select class="form-control" name="golongan_id" id="golongan_id">
                    <option value="0">LAIN-LAIN</option>
                    @foreach($golongan_id as $val)
                    <option value="{{$val->id}}" {{ isset($data['id']) && $data['id']==$val->id ? 'selected' : '' }}>{{$val->nama_gol}}</option>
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
                <th>Kode Jenis</th>
                <th>Nama Jenis</th>
                <th style="text-align: center;">Nama</th>
                <th style="text-align: center;">ukuran</th>
                <th>Keretangan</th>
                <th style="width: 90px;text-align: center;">Status</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead> 
        <tfoot>
            <tr>
                <th>Kode</th>
                <th>Kode Jenis</th>
                <th>Nama Jenis</th>
                <th>Nama</th>
                <th>Ukuran</th>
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