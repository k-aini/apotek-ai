<form name="form_mutasiout" id="form_mutasiout" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="mboId" id="mboId" value="{{ isset($data['mbId']) ? $data['mbId'] : '' }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Asal Unit</label>
                <input type="hidden" id="mboAsalUnit" name="mboAsalUnit" value="{{ isset($data['mbAsalUnit']) ? $data['mbAsalUnit'] : ($unitid == 1 || $unitid == 5 || $unitid == 59 ? '' : $unitid) }}">
                <input type="hidden" id="mboAsalUnitNama" name="mboAsalUnitNama" value="{{ isset($data['mbAsalUnitNama']) ? $data['mbAsalUnitNama'] : $unitname }}">
                @if($unitid == 1 || $unitid == 5 || $unitid == 59)
                    <select name="mboAsalUnit_show" id="mboAsalUnit_show" class="form-select "></select>
                @else
                    <input type="text" name="mboAsalUnitNama_show" id="mboAsalUnitNama_show" class="form-control" value="{{$unitname}}" readonly>
                @endif
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mboUnitNama" name="mboUnitNama" value="{{ isset($data['mbUnitNama']) ? $data['mbUnitNama'] : '' }}">
                <input type="hidden" id="mboUnit_hidden" name="mboUnit_hidden" value="{{ isset($data['mbUnit']) ? $data['mbUnit'] : '' }}">
                <select name="mboUnit" id="mboUnit" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" id="mboBrgId_hidden" name="mboBrgId_hidden" value="{{ isset($data['mbBrgId']) ? $data['mbBrgId'] : '' }}">
                <select name="mboBrgId" id="mboBrgId" class="form-select "></select>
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
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm btn-submit-out">
                    Simpan
                </button>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetailOut" class="display">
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
</form>
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{  asset('/js/mutasiout-formout.js?v=') . rand(1,9) }}"></script>