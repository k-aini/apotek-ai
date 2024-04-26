
<form name="form_add" id="form_add" autocomplete="off" method="POST" action="">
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
    
    

    <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Detail Pengecekan</td>
        <td style="width: 100px;">status</td>  
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data2) > 0)
    @foreach($data2 as $key => $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ $val->detail_pengecekan }}</td>
        <td style="text-align: center;">{{$val->status == 1 ? 'Sudah' : 'Belum'}}</td>   
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
    @else
    <tr>
        <td style="text-align: center;" colspan="7">Tidak Ada Data</td>    
    </tr>
    @endif
</table>

</form>

<script src="{{  asset('/js/sarpras-maintenance-detail.js?v=') . rand(1,9) }}"></script>