<form name="formListLogistik" id="formListLogistik" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableListLogistik" class="display">
            <thead>
                <tr>

                                <th>Jenis</th>
                                <th>Kode Barang</th> 
                                <th>Tgl terima</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">Qty</th> 
                                <th style="width: 100px;text-align: center;">Harga</th>                                
                                <th style="width: 150px;text-align: center;">Aksi</th>

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Tgl terima</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Qty</th>                                
                                <th>harga</th>                               
                                <th>Id</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script src="{{  asset('/js/inputlogistik-formList.js?v=') . rand(1,9) }}"></script>