<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="unit_id" id="unit_id" value="{{$unit_id}}">
    <div class="row">
         
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">No Berita</label>
                <input type="text" class="form-control" name="no_berita" id="no_berita" value="{{ isset($data['id']) ? $data['no_berita'] : '' }}" required readonly/>
            
            </div>
        </div>    
        <div class="col-sm-12"> 
            <div class="form-group mb-3">
                <label class="form-label">Nama Linen </label> 
                <select name="NmBahan" id="NmBahan" class="form-select ">
                </select>
                <input type="hidden" class="form-control" name="nama" id="nama" required />
                <input type="hidden" class="form-control" name="jenis_sub_id" id="jenis_sub_id" required value="{{ isset($data['jenis_sub_id']) ? $data['jenis_sub_id'] : '' }}"/>
                <input type="hidden" class="form-control" name="jenis_id" id="jenis_id" required value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}"/>
                <input type="hidden" class="form-control" name="stock" id="stock" required />
                <input type="hidden" class="form-control" name="harga" id="harga" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required onkeyup="total(this.value)" />
            
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-1">
                <label class="form-label">Ukuran</label>
                <input type="text" class="form-control" name="ukuran" id="ukuran" value="{{ isset($data['ukuran']) ? $data['ukuran'] : '' }}" required readonly  />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Harga</label>
                <input type="text" class="form-control" name="totalHrg" id="totalHrg" value="{{ isset($data['total_harga']) ? $data['total_harga'] : '' }}" required readonly  />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal</label>
                <input type="text" class="form-control calendar" name="tgl_keluar" id="tgl_keluar" value="{{ date('d-m-Y') }}" required />
            </div>
        </div>    
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Keterangan</label>
                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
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
        </button>
        <button type="button" class="btn btn-light btn-refresh-detail">Refresh</button>
    </div>
</form>
<div class="table-responsive mt-3">
    <table id="tableDetail" class="display">
        <thead>
            <tr>
                <th>id</th>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th style="text-align: center;">Nama Bahan</th>
                <th style="width: 90px;text-align: center;">Qty</th>
                <th style="text-align: center;">Satuan</th>
                <th style="width: 200px;text-align: center;">Harga</th>
                <th style="text-align: center;">Aksi</th>
                
            </tr>
        </thead>
        <tfoot>
            <tr>
              <th>id</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Harga</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    var NmBahan = "{{ isset($data['jenis_sub_id']) ? $data['jenis_sub_id'] : '' }}";
</script>
<script src="{{  asset('/js/linen-musnah-form.js?v=') . rand(1,9) }}"></script>