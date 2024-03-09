<form name="form_donerm" id="form_donerm" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <h5><center><strong>Pilih Nomor Permintaan</strong></center></h5>
                <select name="nopermerm" id="nopermerm" class="form-select "></select>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nomor Transaksi</label>
                <input type="hidden" name="nobilling" id="nobilling" class="form-control" readonly>
                <input type="hidden" name="nomerorder" id="nomerorder" class="form-control" readonly>
                <input type="text" name="nopermermtrans" id="nopermermtrans" class="form-control" readonly>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text" name="napas" id="napas" class="form-control" readonly>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nomor RM</label>
                <input type="text" name="normpas" id="normpas" class="form-control" readonly>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Permintaan</label>
                <input type="text" name="tglperm" id="tglperm" class="form-control" readonly>
            </div>
        </div>

    </div>
    <br>
    <p><center><strong>PASTIKAN DATA SUDAH TERSELESAIKAN SEMUANYA, KARENA AKAN OTOMATIS TERSELESAIKAN SEMUA JIKA KLIK SIMPAN!</strong></center></p>
    <div class="table-responsive">
        <table id="tableDoneERM" class="display">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Nomor Transaksi</th>
                    <th style="width: 100px;text-align: center;">Kode Produk</th>
                    <th style="width: 100px;text-align: center;">Nama Produk</th>
                    <th style="width: 150px;text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
    <br>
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
</form>
<script src="{{  asset('/js/ermradiology-doneerm.js?v=') . rand(1,9) }}"></script>