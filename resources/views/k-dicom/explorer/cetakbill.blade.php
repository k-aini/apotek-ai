<form name="form_cetakbill" id="form_cetakbill" autocomplete="off" target="_blank" method="GET" action="{{$urlbill}}">
    @csrf
    <input type="hidden" id="idRad" name="idRad">
    <div class="table-responsive">
        <table id="tableCetakBill" class="display">
            <thead>
                <tr>
                    <th>Last Update</th>
                    <th>Tanggal Transaksi</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Kode Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Last Update</th>
                    <th>Tanggal Transaksi</th>
                    <th>No Billing</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Kode Produk</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
    <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
</form>

<script src="{{ asset('/js/explorer-formcetakbill.js?v=') . rand(1,99) }}"></script>