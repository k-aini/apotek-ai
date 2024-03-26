<form name="formListBahanGizi" id="formListBahanGizi" autocomplete="off" method="POST" action="">
    @csrf
    <div class="table-responsive">
        <table id="tableListBahanGizi" class="display">
            <thead>
                <tr>

                                
                                <th>Kode Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th>Satuan</th>
                                <th style="width: 100px;text-align: center;">stok barang</th> 
                                <th style="width: 100px;text-align: center;">Stok rusak</th>                                
                               

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>Kode Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>ukuran</th>
                                <th>Satuan</th>
                                <th>stok masih</th>                                
                                <th>Stok rusak</th>                               
                                

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{asset('/js/linen-form-list.js?v=') . rand(1,9) }}"></script>