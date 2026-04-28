<form name="formListRak" id="formListRak" autocomplete="off" method="POST" action="">
    @csrf
    <div class="table-responsive">
        <table id="tableListRak" class="display">
            <thead>
                <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Qty</th>
                                <th style="width: 120px;text-align: center;">Letak Rak</th>
                                <th style="width: 180px;text-align: center;">Pindah ke Rak</th>
                                <th style="width: 80px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Qty</th>
                                <th>Letak Rak</th>
                                <th>ID</th>
                                <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script src="{{  asset('/js/inputlogistik-formListRak.js?v=') . rand(1,9) }}"></script>