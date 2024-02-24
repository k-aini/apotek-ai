<form name="form_pasien" id="form_pasien" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="row">
        <div class="col-2">
            <select class="form-control" name="allpasien" id="allpasien" onchange="refresh()">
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
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Periksa</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No Transaksi</th>
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Periksa</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>Produk</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
</form>

<script src="{{ asset('/js/ermradiology-findpasien.js?v=') . rand(1,9) }}"></script>