<form name="formListMantenance" id="formListMantenance" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableListMaintenance" class="display">
            <thead>
                <tr>

                                
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>SN</th>
                                <th style="width: 100px;text-align: center;">Unit</th>
                                <th style="width: 100px;text-align: center;">Ruang</th>                                 
                                <th>Aksi</th>

                </tr>
            </thead>
            <tfoot>
                <tr>

                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>SN</th>
                                <th>Unit</th>
                                <th>Ruang</th>                                
                                <th>Aksi</th>                               
                                

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{asset('/js/it-maintenance-approval.js?v=') . rand(1,9) }}"></script>