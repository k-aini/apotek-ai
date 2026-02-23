<form name="formListBahanGizi" id="formListBahanGizi" autocomplete="off" method="POST" action="">
    @csrf
    <div class="table-responsive">
        <table id="tableListBahanGizi" class="display">
            <thead>
                <tr>

                                
                                <th>Kode Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Ukuran</th>
                                <th>Satuan</th>
                                <th style="width: 100px;text-align: center;">qty</th> 
                                <th style="width: 100px;text-align: center;">harga</th> 
                                <th>Harga Total</th> 
                                <th>Supplier</th>                              
                               

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>Kode Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>ukuran</th>
                                <th>Satuan</th>
                                <th>qty</th>                                
                                <th>harga</th>
                                <th>Harga Total</th> 
                                <th>Supplier</th>                               
                                

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{asset('/js/linen-form-harga.js?v=') . rand(1,9) }}"></script>