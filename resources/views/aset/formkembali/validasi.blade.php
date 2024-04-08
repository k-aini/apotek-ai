<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>
                    <th style="width: 150px;text-align: center;">Kode Barang</th>
                    <th style="width: 200px;text-align: center;">Nama Barang</th>
                    <th style="width: 150px;text-align: center;">Unit Tujuan</th>
                    <th style="width: 150px;text-align: center;">Tanggal Pinjam</th>
                    <th style="width: 50px;text-align: center;">Approval Admin</th>
                    <th style="width: 50px;text-align: center;">Approval Kepala</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Unit Tujuan</th>
                    <th>Tanggal Pinjam</th>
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
<script src="{{ asset('/js/formkembali-formvalidasi.js?v=') . rand(1,9) }}"></script>