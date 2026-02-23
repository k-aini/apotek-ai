<form name="form_undangan" id="form_undangan" autocomplete="off" method="POST" action="{{url('bookingrapat/printQrUndangan')}}">
    @csrf
    <div class="table-responsive"> 
    <input type="hidden" class="form-control" name="id_booking" id="id_booking" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" required  />
        <table id="tabelUndangan" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Nama</th> 
                                <th >No tlp</th> 
                                <th >Jam Undangan</th>                         
                                <th style="width: 200px;text-align: center;">Cetak Undangan</th> 

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>No booking</th>
                                <th>Nama</th>
                                <th>no Tlp</th>
                                <th >Jam Undangan</th> 
                                <th>Cetak Undangan</th>  

                </tr>
            </tfoot>
            <tbody>
            </tbody> 
        </table>
    </div>
    <button type="submit" hidden id="printqrluar" class="btn btn-danger btn-print">Cetak</button>
</form>

<script src="{{asset('/js/rapat-undangan-luar.js?v=') . rand(1,9) }}"></script>
