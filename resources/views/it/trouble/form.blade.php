<form name="form_add" enctype="multipart/form-data" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="idx" id="idx" />
    <input type="hidden" name="unit" id="unit" value="{{ $unitid }}">
    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">

    <input type="hidden" name="username" id="username" value="{{ $username }}"> 
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jenis Trouble</label>
               
                <select class="form-control" name="jenis_trouble" id="jenis_trouble">
                    <option value="INTERNET" >INTERNET</option>
                    <option value="KABEL" >KABEL</option>
                    <option value="ROUTER" >ROUTER</option>
                    <option value="SWITCHUB" >SWITCHUB</option>
                    <option value="MIKROTIK" >MIKROTIK</option>
                    <option value="ACCESS POINT" >ACCESS POINT</option>
                    <option value="FIRE WALL" >FIRE WALL</option>
                    <option value="LAIN-LAIN" >LAIN-LAIN</option>           
                </select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Trouble</label>
                    <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />    
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Trouble</label>
                <input type="text"  class="form-control" name="ket_trouble" id="ket_trouble"  required  /> 
            </div> 
        </div>
        <div class="col-sm-12">
            <div class="mb-3">
                <label class="form-label">Faktor <small>(wajib)</small></label>
                <select class="form-control" name="faktor_id" id="faktor_id" >
                    <option value="">-- Pilih Jenis Faktor --</option>
                    @foreach($ItTroubleFaktor as $val)
                    <option value="{{$val->id}}" {{ isset($data['faktor_id']) && $data['faktor_id']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                 
                    @endforeach
               
                </select>      
            </div>
        </div>
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Penyelesaian</label>
                <textarea rows="3" name="tindakan" id="tindakan" class="form-control " required></textarea>
            </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Estimasi</label>
                <input type="text"  class="form-control" name="estimasi" id="estimasi"  required />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="mb-3">
                <label for="image" class="form-label">Foto trouble <small style="color: red;">*jika ada</small></label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)"  >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
        </div>

        <div class="col-sm-12">
            <img id="image-preview2" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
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




<script src="{{  asset('/js/it-trouble-form.js?v=') . rand(1,9) }}"></script>