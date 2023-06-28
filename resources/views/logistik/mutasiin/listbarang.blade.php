<form name="form_listbarang" id="form_listbarang" autocomplete="off" autocomplete="off" target="_blank" >
    @csrf
    <input type="hidden" id="idbarang" name="idbarang">
    <div class="table-responsive">
        <table id="tableListBarang" class="display">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th style="width: 100px;text-align: center;">Tanggal Terima</th>
                    <th style="width: 100px;text-align: center;">Unit</th>
                    <th style="width: 150px;text-align: center;">Jumlah</th>
                    <th style="width: 150px;text-align: center;">Kondisi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Terima</th>
                    <th>Unit</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
    <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
</form>
<script src="{{ secure_asset('/js/mutasiin-logistik-form.js?v=') . rand(1,9) }}"></script>