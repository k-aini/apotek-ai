<form name="form_izin" id="form_izin" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive"> 
    <input type="hidden" class="form-control" name="id_booking" id="id_booking" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" required  />
        <table id="tableIzin" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Nama</th> 
                                <th >Jabatan</th>
                                <th >Tanggal Rapat</th>
                                <th >Jam</th>
                                <th >Izin</th> 
                                <th >Suket</th> 
                                <th >Alasan</th>                              
                                <th style="width: 200px;text-align: center;">Status</th> 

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
                                <th>Alasan</th>
                                <th>Status</th>  

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/rapat-izin-form.js?v=') . rand(1,9) }}"></script>
