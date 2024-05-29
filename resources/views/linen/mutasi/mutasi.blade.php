<form name="form_mutasiout" id="form_mutasiout" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <input type="hidden" name="unit_id" id="unit_id" value="{{ $unitId }}">
    <div class="row">
        @if($info == 1)
            <div class="alert alert-info"> 
                    <strong>Informasi</strong>
                    Jika unit tujuan bukan linen , maka akan di anggap pinjam.
                
            </div>
        @endif
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" name ="unit_nama" id="unit_nama" value="{{ isset($data['unit_nama']) ? $data['unit_nama'] : $nmLinen }}" required>
                <input type="hidden" name="unit_tujuan_id1" id="unit_tujuan_id1" value="{{ isset($data['unit_tujuan_id']) ? $data['unit_tujuan_id'] : $idLinen }}">
                <select name="unit_tujuan_id" id="unit_tujuan_id" class="form-select "></select>
            </div>
        </div> 
        <div class="col-sm-6">
            <div class="form-group mb-4">
            <label class="form-label">Cari Linen</label>
                    <select name="jenis_sub_id" id="jenis_sub_id" class="form-select ">
                    </select>
                    <input type="hidden" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                    <input type="hidden" name="jenis_id" id="jenis_id" value="{{ isset($data['jenis_id']) ? $data['jenis_id'] : '' }}">
                    <input type="hidden" name="jenis_sub_id1" id="jenis_sub_id1" value="{{ isset($data['id']) ? $data['id'] : '' }}">
                    <input type="hidden" name="ukuran" id="ukuran" value="{{ isset($data['ukuran']) ? $data['ukuran'] : '' }}">
                    <input type="hidden" name="stock" id="stock" value="{{ isset($data['qty']) ? $data['qty'] : '' }}"> 
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-2">
                <label class="form-label">Jenis Linen</label>
                <select class="form-control" name="jenis" id="jenis">
                    @foreach($jenis as $val)
                        <option value="{{$val}}" {{ isset($data['satuan']) && $data['satuan']==$val ? 'selected' : '' }}>{{$val}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah Barang</label>
                <input type="number"  class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required  />
                <span id="qty_warning" style="display: none; color: red;">Jumlah yang di maksukkan Tidak boleh lebih banyak dari Stock!</span>
            </div>
        </div>


        <div class="col-sm-4">
            <div class="form-group mb-2">
                <label class="form-label">Tanggal mutasi</label>
                <input type="text" class="form-control calendar"  name="tgl_serah" id="tgl_serah" value="{{ isset($data['tgl_serah']) ? $data['tgl_serah'] : date('d-m-Y') }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Keterangan</label>
                <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
            </div>    
        </div>
    <br>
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
    var jenis_sub_id = "{{ isset($data['jenis_sub_id']) ? $data['jenis_sub_id'] : '' }}"; 
    var unit_id = "{{ isset($data['unit_tujuan_id']) ? $data['unit_tujuan_id'] : '' }}";  
</script>
<script>
    var stockInput = document.getElementById('stock');
    var qtyInput = document.getElementById('qty');
    var qtyWarning = document.getElementById('qty_warning');

    qtyInput.addEventListener('input', function() {
        var stock = parseFloat(stockInput.value);
        var qty = parseFloat(this.value);
        if (qty > stock) {
            qtyWarning.style.display = 'inline'; 
        } else {
            qtyWarning.style.display = 'none';  
        }
    });
</script>
<script src="{{  asset('/js/linen-mutasi-form.js?v=') . rand(1,9) }}"></script>