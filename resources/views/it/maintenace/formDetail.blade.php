
<form name="form_add" id="form_add" autocomplete="off" method="POST" action="">
    @csrf
  
    <input type="text" name="id" id="id" value="{{ $id}}">
    <input type="hidden" name="nama" id="nama" value="{{ $nama}}">
    <input type="hidden" name="barang_id" id="barang_id" value="{{ $data->brgId}}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Cek Perangkat</label>
                <input type="text" class="form-control" name="nama_perangkat" id="nama_perangkat" value="{{ $nama}}" required readonly />
            </div>
        </div>      
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Unit</label>
                <input type="text" class="form-control" name="unit" id="unit" value="{{ $data->lbUnitNama}}" required readonly/>
                <input type="hidden" class="form-control" name="unitasal_id" id="unitasal_id" value="{{ $data->unitasal_id}}" required readonly/>
            </div>
        </div>      
    </div>

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Ruangan</label>
                <input type="text" class="form-control" name="ruangan" id="ruangan" value="{{ $data->lbRuanganNama}}" required readonly/>
                <input type="hidden" class="form-control" name="ruanganasal_id" id="ruanganasal_id" value="{{ $data->ruanganasal_id}}" required readonly/>
            </div>
        </div>  
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">SN</label>
                <input type="text" class="form-control" name="sn" id="sn" value="{{ $data->brgSN}}" required readonly/>
            </div>
        </div>      
    </div>

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Pengecekan</label>
                <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ $data->tgl_pengecekan}}" required readonly/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Catatan</label>
                <textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Tulias jika ada catatan"  >{{ $data->keterangan}}</textarea>
            </div>    
        </div>  
        
    </div>
    


    <div class="table-responsive mt-3">
        <table id="tableDetailMaintenance" class="display">
            <thead>
                <tr>
                    <th style="width: 90px;text-align: center;">Detail Pengecekan</th>
                    <th style="text-align: center;">status</th>
                </tr>
            </thead> 
            <tfoot>
                <tr>
                    <th>Detail Pengecekan</th>
                    <th>status</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>

</form>

<script src="{{  asset('/js/it-maintenance-detail.js?v=') . rand(1,9) }}"></script>