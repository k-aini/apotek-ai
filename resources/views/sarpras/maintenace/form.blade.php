
<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
  
    <input type="hidden" name="id" id="id" value="{{ $id}}">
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
                <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ date('d-m-Y')}}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Catatan</label>
                <textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Tulias jika ada catatan" required ></textarea>
            </div>    
        </div>  
        
    </div>
    


    <div class="table-responsive mt-3">
        <table id="tableDetail" class="display">
            <thead>
                <tr>
                    <th style="width: 90px;text-align: center;">Kode</th>
                    <th style="text-align: center;">Nama Maintenance</th>
                    <th style="width: 200px;text-align: center;">pemeriksaan</th>
                </tr>
            </thead> 
            <tfoot>
                <tr>
                    <th>Kode Maintenance</th>
                    <th>Nama Maintenance</th>
                    <th>pemeriksaan</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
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

<script src="{{  asset('/js/sarpras-maintenance-form.js?v=') . rand(1,9) }}"></script>