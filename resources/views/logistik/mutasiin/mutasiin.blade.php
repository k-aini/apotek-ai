<form name="form_mutasiin" id="form_mutasiin" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="mbiId" id="mbiId" value="{{ isset($data['mbId']) ? $data['mbId'] : '' }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mbiUnitNama" value="{{ isset($data['mbUnitNama']) ? $data['mbUnitNama'] : $nmlogistik }}">
                <input type="hidden" id="mbiUnit_hidden" value="{{ isset($data['mbUnit']) ? $data['mbUnit'] : $idlogistik }}">
                <select name="mbiUnit" id="mbiUnit" class="form-select " disabled></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" id="mbiAsalUnit" value="{{ isset($data['mbAsalUnit']) ? $data['mbAsalUnit'] : $unitid }}">
                <input type="hidden" id="mbiAsalUnitNama" value="{{ isset($data['mbAsalUnitNama']) ? $data['mbAsalUnitNama'] : $unitname }}">
                <input type="hidden" id="mbiBrgId_hidden" value="{{ isset($data['mbBrgId']) ? $data['mbBrgId'] : '' }}">
                <select name="mbiBrgId" id="mbiBrgId" class="form-select "></select>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Qty</label>
                <input type="hidden" id="qtyawal" value="{{ isset($data['qtyawal']) ? $data['qtyawal'] : '' }}">
                <input type="hidden" id="harga" value="{{ isset($data['harga']) ? $data['harga'] : '' }}">
                <input type="hidden" readonly class="form-control" name="hargaBarang" id="hargaBarang" value="{{ isset($data['hargaBarang']) ? $data['hargaBarang'] : '' }}" required />
                <input type="number"  class="form-control" name="qty" id="qty" value="0" required onkeyup="addharga(this.value)" />
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                
                <label class="form-label">Kondisi Barang</label>
               
                <select name="kondisi" id="kondisi" class="form-select " >
                    <option value="0">BARU</option>
                    <option value="1">RUSAK</option>
                </select>
               
            </div>
        </div>


        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal mutasi</label>
                <input type="date" class="form-control" readonly name="mbiTanggalMutasi" id="mbiTanggalMutasi" value="{{ isset($data['mbTanggalMutasi']) ? $data['mbTanggalMutasi'] : date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">No. Mutasi</label>
                <input type="text" readonly class="form-control" name="mbiNoMutasi" id="mbiNoMutasi" value="{{ isset($data['mbNoMutasi']) ? $data['mbNoMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" readonly class="form-control" name="mbiBrgNama" id="mbiBrgNama" value="{{ isset($data['mbBrgNama']) ? $data['mbBrgNama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="hidden" name="idx" id="idx" />
                <input type="text" readonly class="form-control" name="mbiBrgKodeMutasi" id="mbiBrgKodeMutasi" value="{{ isset($data['mbBrgKodeMutasi']) ? $data['mbBrgKodeMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <button type="button" class="btn btn-primary" onclick="tambahdetailin()">Tambah</button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetail" class="table">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 150px;text-align: center;">Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                    <th style="width: 100px;text-align: center;">Asal Unit</th>
                    <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 100px;text-align: center;">Jumlah</th>
                    <th style="width: 100px;text-align: center;">Kondisi</th>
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
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{ secure_asset('/js/mutasiin-logistik-form.js?v=') . rand(1,9) }}"></script>