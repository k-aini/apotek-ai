<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>
                                 <th>Kode Barang</th> 
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th style="width: 100px;text-align: center;">Jumlah</th>
                                <th style="width: 100px;text-align: center;">satuan</th>
                                <th style="width: 100px;text-align: center;">Tanggal Keluar</th> 
                                <th style="width: 100px;text-align: center;">total harga</th> 
                                <th>Tujuan</th>                               
                                <th style="width: 150px;text-align: center;">Aksi</th>

                </tr>
            </thead>
            <tfoot>
                <tr>
                                 <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Satuan</th> 
                                <th>Tanggal keluar</th>
                                <th>Total harga</th> 
                                <th>Tujuan</th>                                                             
                                <th>Id</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/gizi-out-formvalidasi.js?v=') . rand(1,9) }}"></script>