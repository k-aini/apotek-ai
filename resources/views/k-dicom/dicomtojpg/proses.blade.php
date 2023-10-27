<form name="form_proses" id="form_proses" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableProses" class="display">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Masuk</th>
                    <th style="width: 150px;text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>No RM</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Masuk</th>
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
<script src="{{ asset('/js/dicomtojpg-proses.js?v=') . rand(1,9) }}"></script>