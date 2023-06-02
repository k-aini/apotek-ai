<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">Qty</th>
                                <th style="width: 100px;text-align: center;">Harga</th>
                                <th style="width: 100px;text-align: center;">Garansi (Tahun)</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Qty</th>
                                <th>harga</th>
                                <th>garansi</th>
                                <th>Id</th>
                </tr>
            </tfoot>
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
<script src="{{ asset('/js/inputlogistik-form.js?v=') . rand(1,9) }}"></script>