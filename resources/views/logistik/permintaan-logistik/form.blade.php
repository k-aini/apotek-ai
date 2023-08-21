<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="idx" id="idx" />
    <input type="hidden" name="unit" id="unit" value="{{ $unitid }}">
    <input type="hidden" name="nm_unit" id="nm_unit" value="{{ $unitname }}">
    <input type="hidden" name="username" id="username" value="{{ 'Kepala '.$unitname }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Nama Barang</label> 
                <input type="text" class="form-control" name="nmLogistik" id="nmLogistik" value="">
                
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Jumlah Barang</label>
                <input type="number"  class="form-control" name="qty" id="qty"  required onkeyup="addharga(this.value)" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Perkiraan harga</label>
                <input type="number"  class="form-control" name="perkiraan_harga" id="perkiraan_harga" value="0"  required />
            </div>
        </div>


        <div class="col-sm-12">
            <div class="form-group mb-12">
                    <label class="form-label">Spesifikasi</label>
                     <textarea rows="3" name="spes" id="spes" class="form-control "></textarea>
            </div>
        </div>
        <input type="hidden"  class="form-control" name="noPermintaan" id="noPermintaan" required />
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <button type="button" class="btn btn-primary" onclick="tambahdetail()">Tambah</button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetail" class="table">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Permintaan</th>
                    <th style="width: 150px;text-align: center;">Nama Barang</th>
                    <th style="width: 150px;text-align: center;">Jumlah</th>
                    <th style="width: 100px;text-align: center;">Spesifikasi</th>
                    <th style="width: 100px;text-align: center;">Perkiraan harga</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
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


<script src="{{  asset('/js/logistik-permintaan-form.js?v=') . rand(1,9) }}"></script>