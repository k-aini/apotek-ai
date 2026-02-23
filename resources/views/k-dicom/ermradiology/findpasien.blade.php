<form name="form_pasien" id="form_pasien" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="row">
        <div class="col-2">
            <select class="form-control" name="rirj" id="rirj" onchange="refresh()">
                <option value="1">Rawat Jalan</option>
                <option value="2">Rawat Inap</option>
            </select>
        </div>
        <div class="col-2">
            <select class="form-control" name="pilpasien" id="pilpasien" onchange="refresh()">
                <option value="1">Per Tanggal</option>
                <option value="2">Semua Pasien</option>
            </select>
        </div>
        <div class="col-2">
            <input class="form-control" type="date" name="tgl_transaksi" id="tgl_transaksi" value="{{date('Y-m-d')}}" onchange="refresh()">
        </div>
    </div>
    <hr>
    <div class="table-responsive">
        <table id="tableFind" class="display">
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Kode Asal</th>
                    <th>Tanggal Permintaan</th>
                    <th>Nama Pasien</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No Transaksi</th>
                    <th>Kode Asal</th>
                    <th>Tanggal Permintaan</th>
                    <th>Nama Pasien</th>
                    <th>Status</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
</form>

<script src="{{ asset('/js/ermradiology-findpasien.js?v=') . rand(1,9) }}"></script>