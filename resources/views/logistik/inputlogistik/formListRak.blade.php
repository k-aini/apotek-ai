<form name="formListRak" id="formListRak" autocomplete="off" method="POST" action="">
    @csrf
    <div class="table-responsive">
        <table id="tableListRak" class="display">
            <thead>
                <tr>

                                <th>kode barang</th>
                                <th>Nama Barang</th> 
                                <th>Merk</th>
                                <th>Qty</th>
                                <th style="width: 100px;text-align: center;">Letak Rak</th>    

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>kode barang</th>
                                <th>Nama Barang</th> 
                                <th>Merk</th>
                                <th>Qty</th>                            
                                <th>Letak Rak</th>      

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script src="{{  asset('/js/inputlogistik-formListRak.js?v=') . rand(1,9) }}"></script>