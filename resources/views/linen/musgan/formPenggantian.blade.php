<form name="form_add_ganti" id="form_add_ganti" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
   
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">No Berita</label>
                <input type="text" class="form-control" name="no_berita" id="no_berita" value="{{$noBerita}}" required/>
            </div>
        </div>    
        
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Koordinator Linen</label>
                <input type="text" class="form-control" name="koor_linen" id="koor_linen" value="{{ isset($data['koor_linen']) ? $data['koor_linen'] : '' }}" required />
            
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-1">
                <label class="form-label">PJ Unit Linen</label>
                <input type="text" class="form-control" name="pj_unit" id="pj_unit" value="{{ Auth::user()->name }}" required   />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Manajer Umum</label>
                <input type="text" class="form-control" name="manager" id="manager" value="{{ $manager->nama }}" required readonly   />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal</label>
                <input type="text" class="form-control calendar" name="tgl_berita" id="tgl_berita" value="{{ date('d-m-Y') }}" required />
            </div>
        </div>    
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Keterangan</label>
                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">Bahan Linen tersebut Rusak/Hilang sehingga dilakukan penggantian berupa uang seharga barang Tersebut diatas.</textarea>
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

<script src="{{  asset('/js/linen-beritaPenggantian-form.js?v=') . rand(1,9) }}"></script>