<form name="form_edit" id="form_edit" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ $data->id }}">
    <input type="hidden" name="unit" id="unit" value="{{ $unitid }}">
    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
    <input type="hidden" name="username" id="username" value="{{ 'Kepala '.$unitname }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Nama Barang</label> 
                <input type="text" class="form-control" name="nmLogistik" id="nmLogistik" value="{{ isset($data['nama']) ? $data['nama'] : '' }}">
                
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Jumlah Barang</label>
                <input type="number"  class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}"  required  />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Perkiraan harga</label>
                <input type="number"  class="form-control" name="perkiraan_harga" id="perkiraan_harga" value="{{ isset($data['perkiraan_harga']) ? $data['perkiraan_harga'] : '' }}"  required />
            </div>
        </div>


        <div class="col-sm-12">
            <div class="form-group mb-12">
                    <label class="form-label">Spesifikasi</label>
                     <textarea rows="3" name="spes" id="spes" class="form-control ">{{ isset($data['spesifikasi']) ? $data['spesifikasi'] : '' }}</textarea>
            </div>
        </div>
        <input type="text"  class="form-control" name="noPermintaan" id="noPermintaan" value="{{ isset($data['permintaan_id']) ? $data['permintaan_id'] : '' }}" required />
        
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


<script src="{{  asset('/js/logistik-permintaan-formEdit.js?v=') . rand(1,9) }}"></script>