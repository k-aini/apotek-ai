<form name="form_add_musnah" id="form_add_musnah" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
   
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">No Berita</label>
                <input type="text" class="form-control" name="no_berita" id="no_berita" value="--/KSHSemarang/Gizi/--/{{date('Y')}}" required/>
            </div>
        </div>    
        
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Koordinator Dapur</label>
                <input type="text" class="form-control" name="koor_dapur" id="koor_dapur" value="{{ isset($data['koor_dapur']) ? $data['koor_dapur'] : '' }}" required />
            
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-1">
                <label class="form-label">PJ Unit Gizi</label>
                <input type="text" class="form-control" name="pj_unit" id="pj_unit" value="{{ Auth::user()->name }}" required   />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Manajer Penunjang Medik</label>
                <input type="text" class="form-control" name="manager_pen" id="manager_pen" value="{{ $manager->nama }}" required readonly   />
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
                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan">Bahan makanan tersebut diatas telah diperiksa dan terdapat rusak/busuk dan tidak memungkinkan untuk digunakan kembali.</textarea>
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

<!-- <script>
    // JavaScript function to convert Arabic numerals to Roman numerals
    function romanNumerals(num) {
        var roman = ["", "I", "II", "III", "IV", "V", "VI", "VII", "VIII", "IX", "X", "XI", "XII"];
        return roman[num];
    }
</script> -->

<script src="{{  asset('/js/gizi-beritamusnah-form.js?v=') . rand(1,9) }}"></script>