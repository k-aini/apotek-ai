<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>
                                 <th>Kode Barang</th> 
                                 <th>Golongan Barang</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th style="width: 100px;text-align: center;">satuan</th>
                                <th style="width: 100px;text-align: center;">harga satuan</th> 
                                <th style="width: 100px;text-align: center;">total harga</th>                                
                                <th style="width: 150px;text-align: center;">Aksi</th>

                </tr>
            </thead>
            <tfoot>
                <tr>
                                 <th>Kode Barang</th>
                                 <th>Golongan Barang</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Satuan</th> 
                                <th>Harga Satuan</th>
                                <th>Total harga</th>                                                              
                                <th>Id</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/linen-pembelian-formvalidasi.js?v=') . rand(1,9) }}"></script>