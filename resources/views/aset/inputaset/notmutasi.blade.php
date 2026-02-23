<form name="form_notmutasi" id="form_notmutasi" autocomplete="off" method="POST" action="#">
    @csrf
    <div class="table-responsive">
        <table id="tableNotMutasi" class="display">
            <thead>
                <tr>
                    <th>Tgl Terima</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Merk</th>
                    <th style="width: 100px;text-align: center;">Tipe</th>
                    <th style="width: 100px;text-align: center;">SN</th>
                    <th style="width: 100px;text-align: center;">Harga</th>
                    <th style="width: 100px;text-align: center;">Supplier</th>
                    <th style="width: 100px;text-align: center;">Keterangan</th>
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
                    <th></th>
                    <th>Supplier</th>
                    <th>Keterangan</th>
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
<script src="{{ asset('/js/inputaset-formnotmutasi.js?v=') . rand(1,9) }}"></script>