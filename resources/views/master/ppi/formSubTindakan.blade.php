<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="tindakan_id" id="tindakan_id" value="{{ isset($tindakan_id) ? $tindakan_id : '' }}">
    <input type="hidden" name="id" id="id" value="">
    <div class="row">
        
        
    
        <div class="col-sm-12 jenis">
            <div class="form-group mb-3">
                <label class="form-label">Jenis PPI</label>
                <select class="form-control" name="jenis_id" id="jenis_id" value="{{ isset($data['jenis_nama_sub']) ? $data['jenis_nama_sub'] : '' }}">
                </select>
            </div>
        </div>
        <div class="col-sm-12 jenis" style="display: none;">
            <div class="form-group mb-3">
                <label class="form-label">Sub Jenis</label>
                <select class="form-control" name="jenis_sub_id" id="jenis_sub_id" >
                </select>
                <input type="hidden" name="tindakan_nama_sub" id="tindakan_nama_sub" value="">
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
    <table id="tableDetailTindakan" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">Kode</th>
                <!-- <th>Nama Tindakan</th> -->
                <th>Nama Jenis</th>
                <th style="text-align: center;">Nama</th>
                <th>Keretangan</th>
                <th style="width: 90px;text-align: center;">Status</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead> 
        <tfoot>
            <tr>
                <th>Kode</th>
                <!-- <th>Nama Tindakan</th> -->
                <th>Nama Jenis</th>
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
<script>
    var jenis_id = "{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}";
    var jenis_sub_id = "{{ isset($data['jenis_sub_id']) ? $data['jenis_sub_id'] : '' }}";
</script>

<script src="{{  asset('/js/ppi-tindakan-submenu.js?v=') . rand(1,9) }}"></script>