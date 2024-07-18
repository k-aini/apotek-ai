<form name="form_listpasienpasien" id="form_listpasienpasien" autocomplete="off" target="_blank" method="GET" action="{{$url}}">
    @csrf
    <input type="hidden" id="idStudBaca" name="idStudBaca" value="{{$id}}">
    <input type="hidden" id="idSerBaca" name="idSerBaca">
    <div class="table-responsive">
        <table id="tableCetakSeries" class="display">
            <thead>
                <tr>
                    <th>Tanggal Transaksi</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Tanggal Transaksi</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
    <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
</form>

<script src="{{ asset('/js/explorer-cetakperseries.js?v=') . rand(1,9) }}"></script>