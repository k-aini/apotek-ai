<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="pinjId" id="pinjId" value="{{ isset($data['pinjId']) ? $data['pinjId'] : '' }}">
    <input type="hidden" name="editdata" id="editdata" value="{{$editdata}}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Barang</label>
                <input type="hidden" id="pinjKdBrgMutasi" name="pinjKdBrgMutasi" value="{{ isset($data['pinjKdBrgMutasi']) ? $data['pinjKdBrgMutasi'] : '' }}">
                <input type="hidden" id="pinjNmBarang" name="pinjNmBarang" value="{{ isset($data['pinjNmBarang']) ? $data['pinjNmBarang'] : '' }}">
                <input type="hidden" id="pinjUnit" name="pinjUnit" value="{{ isset($data['pinjUnit']) ? $data['pinjUnit'] : '' }}">
                <input type="hidden" id="pinjUnitNama" name="pinjUnitNama" value="{{ isset($data['pinjUnitNama']) ? $data['pinjUnitNama'] : '' }}">
                <input type="hidden" id="pinjIdListBrg_hidden" value="{{ isset($data['pinjIdListBrg']) ? $data['pinjIdListBrg'] : '' }}">
                <select name="pinjIdListBrg" id="pinjIdListBrg" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Unit Tujuan</label>
                <input type="hidden" id="pinjUnitTujuanNama" name="pinjUnitTujuanNama" >
                <input type="hidden" id="pinjUnitTujuan_hidden" value="{{ isset($data['pinjUnitTujuan']) ? $data['pinjUnitTujuan'] : '' }}">
                <select name="pinjUnitTujuan" id="pinjUnitTujuan" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" class="form-control" name="pinjTanggal" id="pinjTanggal" value="{{ isset($data['pinjTanggal']) ? $data['pinjTanggal'] : '' }}" onchange="getkodepinjam(this.value)"/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Kode Pinjam</label>
                <input type="text" class="form-control" name="pinjKodePinjam" id="pinjKodePinjam" value="{{ isset($data['pinjKodePinjam']) ? $data['pinjKodePinjam'] : '' }}" readonly/>
            </div>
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

    <br>
    <div class="table-responsive">
        <table id="tableDetail" class="display">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 200px;text-align: center;">Nama Barang</th>
                    <th style="width: 150px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 150px;text-align: center;">Tanggal Pinjam</th>
                    <th style="width: 50px;text-align: center;">Aksi</th>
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
<script src="{{  asset('/js/formpinjam-form.js?v=') . rand(1,9) }}"></script>