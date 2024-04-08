<form name="formListBahanGizi" id="formListBahanGizi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableListBahanGizi" class="display">
            <thead>
                <tr>

                                
                                <th>Kode Barang</th>
                                <th>Jenis</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th style="width: 100px;text-align: center;">Tanggal Keluar</th>                              
                                <th>Tanggal validasi</th>
                                <th>status</th>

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
                                <th>Tanggal validasi</th> 
                                <th>status</th>                           
                                

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{asset('/js/gizi-form-list-out.js?v=') . rand(1,9) }}"></script>