<form name="form_mutasiout" id="form_mutasiout" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="username" id="username" value="{{ $username }}">
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group mb-4">
                <label class="form-label">Tujuan Unit</label>
                <input type="hidden" id="mbUnitNama" value="">
                <input type="hidden" id="mbUnit_hidden" value="">
                <select name="mbUnit" id="mbUnit" class="form-select "></select>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-4">
                <label class="form-label">Nama Paket</label>
                <select name="paketKode" id="paketKode" class="form-select "></select> 
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-4">
                <label class="form-label">Jumlah Paket</label>
                <input type="number" class="form-control" name="qty_paket" id="qty_paket" value="" min="1" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">Tanggal mutasi</label>
                <input type="date" class="form-control" readonly name="mbTanggalMutasi" id="mbTanggalMutasi" value="{{ date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group mb-2">
                <label class="form-label">No. Mutasi</label>
                <input type="text" readonly class="form-control" name="mbNoMutasi" id="mbNoMutasi" value="" required />
            </div>
        </div>
        
        <div class="col-sm-12 text-end">
            <div class="form-group mb-3">
                <button type="button" class="btn btn-warning" onclick="tambahpaketout()">Tambah Paket</button>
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
        <button type="button" class="btn btn-primary btn-sm btn-submit-out-paket">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script src="{{ asset('/js/mutasioutlogistik-paket.js?v=') . rand(1,99) }}"></script>
