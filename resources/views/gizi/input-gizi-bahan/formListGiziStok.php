<form name="formGiziStock" id="formGiziStock" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableformGiziStock" class="display">
            <thead>
                <tr>

                                
                                <th>Kode Barang</th> 
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th style="width: 100px;text-align: center;">stok</th>
                                <th style="width: 100px;text-align: center;">stok masih</th>
                                <th style="width: 100px;text-align: center;">stok keluar</th> 
                                <th style="width: 100px;text-align: center;">Stok retur</th>                                
                               

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>Kode Barang</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>stok</th>
                                <th>stok masih</th>
                                <th>stok keluar</th>                                
                                <th>Stok retur</th>                               
                                

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script src="{{  asset('/js/gizi-form-list.js?v=') . rand(1,9) }}"></script>