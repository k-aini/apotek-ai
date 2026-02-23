<form name="form_listbarang" id="form_listbarang" autocomplete="off" autocomplete="off" target="_blank" method="GET" action="{{url('mutasiout/printData')}}">
    @csrf
    <input type="hidden" id="idbarang" name="idbarang">
    <div class="table-responsive">
        <table id="tableListBarang" class="display">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Tipe barang</th>
                    <th style="width: 50px;text-align: center;">SN</th>
                    <th style="width: 100px;text-align: center;">Tanggal Terima</th>
                    <th style="width: 100px;text-align: center;">Unit</th>
                    <th style="width: 100px;text-align: center;">Ruangan</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Tipe barang</th>
                    <th>SN</th>
                    <th>Tanggal Terima</th>
                    <th>Unit</th>
                    <th>Ruangan</th>
                    <th>ID</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
    <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
</form>
<script>
    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";
</script>
<script src="{{  asset('/js/mutasiout-formlist.js?v=') . rand(1,9) }}"></script>