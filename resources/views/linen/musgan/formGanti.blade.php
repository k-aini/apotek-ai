<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="unit" id="unit" value="{{Auth::user()->unit}}">
    <div class="row">
         
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">No Berita</label>
                <input type="text" class="form-control" name="no_berita" id="no_berita" value="{{ isset($data['id']) ? $data['no_berita'] : '' }}" required readonly/>
            
            </div>
        </div>
        
        <div class="col-sm-12">
            <div class="mb-3">
                <label class="form-label">Unit<small>(wajib)</small></label>

                    @if (Auth::user()->unit == 1)
                        <select class="form-control" name="unit_id" id="unit_id" onchange="onUnitChange()">
                            <option value="">-- Pilih Unit --</option>
                                @foreach($unit as $val)
                            <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                                @endforeach
                        </select>
                    @else
                        <input type="text" class="form-control" name="unit_id" id="unit_id" value="{{ Auth::user()->unit_name }}" readonly required />
                            @endif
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
                <input type="hidden" class="form-control" name="stock" id="stock" required  oninput="validateQty(this)" />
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
            <div class="mb-3">
                <label for="image" class="form-label">Gambar Kerusakan?Barang <small>*optional</small></label>
                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image"value="{{ isset($data['image']) ? $data['image'] : '' }}" onchange="previewImage(this)"  >
                        @error('image')
                        <div class="invalid-feedback">
                        {{$masage}}
                        <div>
                        @enderror
            </div>
        </div>
        <div class="col-sm-12">
            <img id="image-preview1" src="" alt="Preview Image" style="height: 5cm; width: 5cm; display: none;">
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Keterangan</label>
                    <textarea rows="3" class="form-control" name="keterangan" id="keterangan"></textarea>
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
                <th style="text-align: center;">Ukuran</th>
                <th style="width: 200px;text-align: center;">Harga</th>
                <th >Gambar</th>
                <th style="text-align: center;">Aksi</th>
                
            </tr>
        </thead>
        <tfoot>
            <tr>
              <th>id</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Qty</th>
                <th>Ukuran</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>

<script>
    var NmBahan = "{{ isset($data['jenis_sub_id']) ? $data['jenis_sub_id'] : '' }}";
    function onUnitChange() {
        $('#NmBahan').val(null).trigger('change'); 
    }
</script>
<script src="{{  asset('/js/linen-ganti-form.js?v=') . rand(1,9) }}"></script>