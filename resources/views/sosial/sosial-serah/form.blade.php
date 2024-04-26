<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    
    <div class="row">

    <div class="col-sm-12">
        <div class="form-group mb-3">
            <label>Sumber Dana</label>
            <div class="input-group mb-3">
                <select name="sumber_dana" id="sumber_dana" class="form-select" required onchange="toggleFields(this)">
                    <option value="">Pilih Sumber dana</option>    
                    <option value="KAS">KAS</option>
                    <option value="SOSIAL">SOSIAL</option>                                    
                </select>
            </div>    
        </div>
    </div>

    <div class="col-sm-12" id="sosial_id_container" style="display: none;">
        <div class="form-group mb-3">
            <label class="form-label">Sosial</label>
            <select class="form-control" name="sosial_id" id="sosial_id">
                @foreach($sosial_id as $val)
                    <option value="{{$val->sosial_id}}">{{$val->nama}} - {{$val->jumlah}}</option>
                @endforeach
            </select>
            <input type="hidden" class="form-control" name="sosial_nama" id="sosial_nama" value="{{ isset($sosial_id[0]->nama) ? $sosial_id[0]->nama : '' }}" required />
        </div>
    </div>

    <div class="col-sm-12" id="jumlah_container" style="display: none;">
        <div class="form-group mb-3">
            <label class="form-label">Jumlah</label>
            <input type="text" class="form-control money" name="jumlah" id="jumlah" value="{{ $kas }}" required readonly />
        </div>
    </div>

        <div class="col-sm-12" id="nilai_container" style="display: none;">
            <div class="form-group mb-3">
                <label class="form-label">Jumlah Terkumpul</label>
                <input type="text" class="form-control money" name="nilai" id="nilai" value="{{ isset($sosial_id[0]->jumlah) ? $sosial_id[0]->jumlah : '' }}" required readonly/>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Dalam bentuk</label>
                <select class="form-control" name="sosial_bentuk_id" id="sosial_bentuk_id" >
                    @foreach($sosial_bentuk as $val)
                    <option value="{{$val->id}}" {{ isset($data['nama']) && $data['nama']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                    @endforeach
                </select>
                
            </div>
        </div>
        
        <div class="col-sm-6">
            <div class="form-group mb-3">
            <label class="form-label">
                Jumlah Yang di Serahkan <span style="color: black;"></span>
                <small><span style="color: red;">Dalam rupiah</span></small>
            </label>

                <input type="text" class="form-control money" name="jumlah_serah" id="jumlah_serah" value="" required  />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Diserahkan Oleh</label>
                <input type="text" class="form-control" name="penyerahan_by" id="penyerahan_by" value="{{ isset($data['penyerahan_by']) ? $data['penyerahan_by'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Penerima</label>
                <input type="text" class="form-control" name="penerima" id="penerima" value="{{ isset($data['penerima']) ? $data['penerima'] : '' }}" required  />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="mb-3">
                <label for="image" class="form-label">Foto penyerahan <small style="color: red;">*jika ada</small></label>
                <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)"  >
                @error('image')
                <div class="invalid-feedback">
                    {{$masage}}
                    <div>
                @enderror
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3"> 
                <label class="form-label">Tanggal Penyerahan</label>
                    <input type="text" class="form-control calendar" name="tanggal" id="tanggal" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />    
            </div>
        </div>

        <div class="col-sm-12">
            <img id="image-preview1" src="" alt="Preview Image" style="height: 3cm; width: 3cm; display: none;">
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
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
<script src="{{  asset('/js/sosial-serah-form.js?v=') . rand(1,9) }}"></script>