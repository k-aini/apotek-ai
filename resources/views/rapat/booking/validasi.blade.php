<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Jenis Rapat</th> 
                                <th style="width: 100px;text-align: center;">Ruangan Rapat</th>
                                <th >Tanggal Booking</th>
                                <th style="width: 100px;text-align: center;">Jam Mulai</th>
                                <th style="width: 100px;text-align: center;">Jam Selesai</th> 
                                <th style="width: 100px;text-align: center;">PIC</th>
                                <th style="width: 100px;text-align: center;">Keterangan</th>                               
                                <th style="width: 50px;text-align: center;">Aksi</th> 

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>No booking</th>
                                <th>Jenis</th>
                                <th>Ruang rapat</th>
                                <th >Tanggal Booking</th>
                                <th>Jam mulai</th>
                                <th>Jam selesai</th>
                                <th>PIC</th>
                                <th>keterangan</th>                                
                                <th>Id</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/booking-formvalidasi.js?v=') . rand(1,9) }}"></script>
