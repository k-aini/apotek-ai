<form name="form_pembatalan" id="form_pembatalan" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tablePembatalan" class="display">
            <thead>
                <tr>
                    <th>Kode Mutasi</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Terima</th>
                    <th style="width: 100px;text-align: center;">Unit</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Mutasi</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Mutasi</th>
                    <th>Unit</th>
                    <th>ID</th>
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
<script src="{{  asset('/js/mutasiout-pembatalan.js?v=') . rand(1,9) }}"></script>