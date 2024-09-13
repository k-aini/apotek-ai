<form name="form_hapus" id="form_hapus" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableHapusBarang" class="display">
            <thead>
                <tr>
                    <th>Tgl Terima</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Merk</th>
                    <th style="width: 100px;text-align: center;">Tipe</th>
                    <th style="width: 100px;text-align: center;">SN</th>
                    <th style="width: 100px;text-align: center;">Unit</th>
                    <th style="width: 100px;text-align: center;">Ruangan</th>
                    <th style="width: 100px;text-align: center;">Harga</th>
                    <th style="width: 100px;text-align: center;">Supplier</th>
                    <th style="width: 50px;text-align: center;">aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Tgl Terima</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Merk</th>
                    <th>Tipe</th>
                    <th>SN</th>
                    <th>Unit</th>
                    <th>Ruangan</th>
                    <th></th>
                    <th>Supplier</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script src="{{  asset('/js/mutasiin-formhapus.js?v=') . rand(1,9) }}"></script>