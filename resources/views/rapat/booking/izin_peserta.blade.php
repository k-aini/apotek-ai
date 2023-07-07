<form name="form_izin" id="form_izin" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableIzin" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Nama</th> 
                                <th style="width: 100px;text-align: center;">Jabatan</th>
                                <th >Tanggal Rapat</th>
                                <th style="width: 100px;text-align: center;">Jam</th>
                                <th style="width: 100px;text-align: center;">Izin</th> 
                                <th style="width: 100px;text-align: center;">Suket</th>                               
                                <th style="width: 50px;text-align: center;">Status</th> 

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>No booking</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th >Tanggal Rapat</th>
                                <th>Jam</th>
                                <th>Izin</th>
                                <th>Suket</th>
                                <th>Status</th>  

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/rapat-izin-form.js?v=') . rand(1,9) }}"></script>
