<form name="form_validasi" id="form_validasi" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive">
        <table id="tableValidasi" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Jenis Rapat</th> 
                                <th style="width: 100px;text-align: center;">Ruangan Rapat</th>
                                <th style="width: 100px;text-align: center;">Jam Mulai</th>
                                <th style="width: 100px;text-align: center;">Jam Selesai</th> 
                                <th style="width: 100px;text-align: center;">PIC</th>                               
                                <th style="width: 50px;text-align: center;">Aksi</th> 

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>No booking</th>
                                <th>Jenis</th>
                                <th>Ruang rapat</th>
                                <th>Jam mulai</th>
                                <th>Jam selesai</th>
                                <th>PIC</th>                                
                                <th>Id</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>
<script>

    // var barang_jenis_id = "{{ isset($data['barang_jenis_id']) ? $data['barang_jenis_id'] : '' }}";
    // var barang_kategori_id = "{{ isset($data['barang_kategori_id']) ? $data['barang_kategori_id'] : '' }}";
    // var satuan = "{{ isset($data['satuan']) ? $data['satuan'] : '' }}";

</script>
<<<<<<< HEAD
<script src="{{ asset('/js/booking-formvalidasi.js?v=') . rand(1,9) }}"></script>
=======
<script src="{{  asset('/js/booking-formvalidasi.js?v=') . rand(1,9) }}"></script>
>>>>>>> 7e8c778af5456991a130248cf3cc6a5255d2a3a2
