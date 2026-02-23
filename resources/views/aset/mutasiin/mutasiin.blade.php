<form name="form_mutasiin" id="form_mutasiin" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="mbiId" id="mbiId" value="{{ isset($data['mbId']) ? $data['mbId'] : '' }}">
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Asal Unit</label>
                <input type="hidden" id="mbiAsalUnit" name="mbiAsalUnit" value="{{ isset($data['mbAsalUnit']) ? $data['mbAsalUnit'] : ($unitid == 1 || $unitid == 5 || $unitid == 59 ? '' : $unitid) }}">
                <input type="hidden" id="mbiAsalUnitNama" name="mbiAsalUnitNama" value="{{ isset($data['mbAsalUnitNama']) ? $data['mbAsalUnitNama'] : $unitname }}">
                @if($unitid == 1 || $unitid == 5 || $unitid == 59)
                    <select name="mbiAsalUnit_show" id="mbiAsalUnit_show" class="form-select "></select>
                @else
                    <input type="text" name="mbiAsalUnitNama_show" id="mbiAsalUnitNama_show" class="form-control" value="{{$unitname}}" readonly>
                @endif
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mbiUnitNama" name="mbiUnitNama" value="{{ isset($data['mbUnitNama']) ? $data['mbUnitNama'] : $nmaset }}">
                <input type="hidden" id="mbiUnit_hidden" name="mbiUnit_hidden" value="{{ isset($data['mbUnit']) ? $data['mbUnit'] : $idaset }}">
                <select name="mbiUnit" id="mbiUnit" class="form-select " disabled></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="hidden" id="mbiBrgId_hidden" name="mbiBrgId_hidden" value="{{ isset($data['mbBrgId']) ? $data['mbBrgId'] : '' }}">
                <select name="mbiBrgId" id="mbiBrgId" class="form-select "></select>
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
                <input type="hidden" class="form-control" name="mbiBrgKode" id="mbiBrgKode" value="{{ isset($data['mbBrgKode']) ? $data['mbBrgKode'] : '' }}" required />
                <input type="text" readonly class="form-control" name="mbiBrgNama" id="mbiBrgNama" value="{{ isset($data['mbBrgNama']) ? $data['mbBrgNama'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" readonly class="form-control" name="mbiBrgKodeMutasi" id="mbiBrgKodeMutasi" value="{{ isset($data['mbBrgKodeMutasi']) ? $data['mbBrgKodeMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Alasan Pengembalian</label>
                <input type="text" class="form-control" name="mbiAlasanMutasi" id="mbiAlasanMutasi" value="{{ isset($data['mbAlasanMutasi']) ? $data['mbAlasanMutasi'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm btn-submit">
                    Simpan
                </button>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table id="tableDetailIn" class="display">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Mutasi</th>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 150px;text-align: center;">Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Mutasi</th>
                    <th style="width: 100px;text-align: center;">Asal Unit</th>
                    <th style="width: 100px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 200px;text-align: center;">Alasan</th>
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
<script src="{{  asset('/js/mutasiin-form.js?v=') . rand(1,9) }}"></script>