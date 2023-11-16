<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Bahan </label> 
                <select name="NmBahan" id="NmBahan" class="form-select "> 
                </select>
                <input type="hidden" class="form-control" name="nama" id="nama" required />
                <input type="hidden" class="form-control" name="gizibahan_sub_id" id="gizibahan_sub_id" required value="{{ isset($data['gizibahan_sub_id']) ? $data['gizibahan_sub_id'] : '' }}"/>
                <input type="hidden" class="form-control" name="gizibahan_id" id="gizibahan_id" required value="{{ isset($data['gizibahan_id']) ? $data['gizibahan_id'] : '' }}"/>
                <input type="hidden" class="form-control" name="jenis" id="jenis" />
                <input type="hidden" class="form-control" name="stock" id="stock" required />
                <input type="hidden" class="form-control" name="harga" id="harga" required />
                <input type="hidden" class="form-control" name="input_id" id="input_id" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan</label>
                <select class="form-control" name="tujuan" id="tujuan">
                    <option value="">--Tujuan Pengeluaran --</option> 
                    <option value="DAPUR" >DAPUR</option>
                    <option value="UNIT" >UNIT</option>           
                </select>
            </div>
        </div>

        <div class="col-sm-12 unit" style="display: none;">
            <div class="form-group mb-3">
                <label class="form-label">UNIT TUJUAN</label>
                <select class="form-control" name="unit_tujuan" id="unit_tujuan">
                </select>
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
                <label class="form-label">satuan</label>
                <input type="text" class="form-control" name="satuan" id="satuan" value="{{ isset($data['satuan']) ? $data['satuan'] : '' }}" required readonly  />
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
    </div>
</form>

<script>
    var NmBahan = "{{ isset($data['gizibahan_sub_id']) ? $data['gizibahan_sub_id'] : '' }}";
</script>
<script src="{{  asset('/js/gizi-out-form.js?v=') . rand(1,9) }}"></script>