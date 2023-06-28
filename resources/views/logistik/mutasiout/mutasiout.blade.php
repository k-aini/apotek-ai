<form name="form_mutasiout" id="form_mutasiout" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="text" name="mbId" id="mbId" value="{{ isset($data['mbId']) ? $data['mbId'] : '' }}">
    <input type="text" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mbUnitNama" value="{{ isset($data['mbUnitNama']) ? $data['mbUnitNama'] : '' }}">
                <input type="hidden" id="mbUnit_hidden" value="{{ isset($data['mbUnit']) ? $data['mbUnit'] : '' }}">
                <select name="mbUnit" id="mbUnit" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" id="mbAsalUnit" value="{{ isset($data['unitTujuanId']) ? $data['unitTujuanId'] : '' }}">
                <input type="hidden" id="mbAsalUnitNama" value="{{ isset($data['unitTujuan']) ? $data['unitTujuan'] : '' }}">
                <input type="hidden" id="mbBrgId_hidden" value="{{ isset($data['mbBrgId']) ? $data['mbBrgId'] : '' }}">
                <input type="hidden" id="id_keluar" value="{{ isset($data['id_keluar']) ? $data['id_keluar'] : '' }}">
                <input type="hidden" id="qtyawal" value="{{ isset($data['qty']) ? $data['qty'] : '' }}">
                <input type="hidden" id="brgqtyawal" value="{{ isset($data['brgStok']) ? $data['brgStok'] : '' }}">
                <input type="hidden" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}">
                <select name="brgKode2" id="brgKode2" class="form-select "></select> 
            </div>
        </div>

        <div class="col-sm-4">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah Barang</label>
                <input type="number"  class="form-control" name="qty" id="qty" value="{{ isset($data['qty']) ? $data['qty'] : '' }}" required onkeyup="addharga(this.value)" />
            </div>
        </div>


        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Tanggal mutasi</label>
                <input type="date" class="form-control" readonly name="mbTanggalMutasi" id="mbTanggalMutasi" value="{{ isset($data['mbTanggalMutasi']) ? $data['mbTanggalMutasi'] : date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">No. Mutasi</label>
                <input type="hidden" id="mutasilama" value="{{ isset($data['mutasilama']) ? $data['mutasilama'] : '' }}">
                <input type="text" readonly class="form-control" name="mbNoMutasi" id="mbNoMutasi" value="{{ isset($data['mbNoMutasi']) ? $data['mbNoMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Nama Barang</label>
                <input type="text" readonly class="form-control" name="mbBrgNama" id="mbBrgNama" value="{{ isset($data['mbBrgNama']) ? $data['mbBrgNama'] : '' }}" required />
            </div>
        </div>
       
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Kode Barang</label>
                <input type="hidden" name="idx" id="idx" />
                <input type="text" readonly class="form-control" name="mbBrgKodeMutasi" id="mbBrgKodeMutasi" value="{{ isset($data['mbBrgKodeMutasi']) ? $data['mbBrgKodeMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Harga Barang</label>
                
                <input type="text" readonly class="form-control" name="hargaBarang" id="hargaBarang" value="{{ isset($data['hargaBarang']) ? $data['hargaBarang'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <button type="button" class="btn btn-primary" onclick="tambahdetailout()">Tambah</button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetail2" class="table">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 150px;text-align: center;">Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                    <th style="width: 100px;text-align: center;">Asal Unit</th>
                    <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 100px;text-align: center;">Jumlah</th>
                    <th style="width: 100px;text-align: center;">harga</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <br>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit-out">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{ secure_asset('/js/mutasioutlogistik-form.js?v=') . rand(1,9) }}"></script>