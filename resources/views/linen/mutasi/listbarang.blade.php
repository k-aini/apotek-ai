<form name="form_listbarang" id="form_listbarang" autocomplete="off" autocomplete="off" target="_blank" method="GET" action="">
    @csrf
 
    <div class="table-responsive">
        <table id="tableListBarang" class="display">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Ukuran</th>
                    <th style="width: 100px;text-align: center;">Qty</th>
                    <th style="width: 100px;text-align: center;">Unit</th>
                    <th>Keterangan</th>
                    
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Ukuran</th>
                    <th>Qty</th>
                    <th>Unit</th> 
                    <th>Keterangan</th> 
                    
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
    
</form>

<script src="{{  asset('/js/linen-mutasi-list-unit.js?v=') . rand(1,9) }}"></script>