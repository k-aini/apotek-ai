<form name="form_mutasiout" id="form_mutasiout" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="mboId" id="mboId" value="{{ isset($data['mbId']) ? $data['mbId'] : '' }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mboUnitNama" value="{{ isset($data['mbUnitNama']) ? $data['mbUnitNama'] : '' }}">
                <input type="hidden" id="mboUnit_hidden" value="{{ isset($data['mbUnit']) ? $data['mbUnit'] : '' }}">
                <select name="mboUnit" id="mboUnit" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" id="mboAsalUnit" value="{{ isset($data['mbAsalUnit']) ? $data['mbAsalUnit'] : $unitid }}">
                <input type="hidden" id="mboAsalUnitNama" value="{{ isset($data['mbAsalUnitNama']) ? $data['mbAsalUnitNama'] : $unitname }}">
                <input type="hidden" id="mboBrgId_hidden" value="{{ isset($data['mbBrgId']) ? $data['mbBrgId'] : '' }}">
                <select name="mboBrgId" id="mboBrgId" class="form-select "></select>
            </div>
        </div>


        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Qty</label>
                <input type="text" class="form-control"  name="qty" id="qty" value="0" required />
            </div>
        </div>


        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal mutasi</label>
                <input type="date" class="form-control" readonly name="mboTanggalMutasi" id="mboTanggalMutasi" value="{{ isset($data['mbTanggalMutasi']) ? $data['mbTanggalMutasi'] : date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">No. Mutasi</label>
                <input type="text" readonly class="form-control" name="mboNoMutasi" id="mboNoMutasi" value="{{ isset($data['mbNoMutasi']) ? $data['mbNoMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" class="form-control" name="mboBrgKode" id="mboBrgKode" value="{{ isset($data['mbBrgKode']) ? $data['mbBrgKode'] : '' }}" required />
                <input type="text" readonly class="form-control" name="mboBrgNama" id="mboBrgNama" value="{{ isset($data['mbBrgNama']) ? $data['mbBrgNama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="hidden" name="idx" id="idx" />
                <input type="text" readonly class="form-control" name="mboBrgKodeMutasi" id="mboBrgKodeMutasi" value="{{ isset($data['mbBrgKodeMutasi']) ? $data['mbBrgKodeMutasi'] : '' }}" required />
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
<script src="{{ asset('/js/mutasiout-form.js?v=') . rand(1,9) }}"></script>