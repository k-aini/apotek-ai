<form name="form_app" id="form_app" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <div class="table-responsive"> 
    <input type="hidden" class="form-control" name="id_booking" id="id_booking" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" required  />
        <table id="tableApp" class="display">
            <thead>
                <tr>

                                <th>Id</th>
                                <th>Nama</th> 
                                <th >Jabatan</th>                             
                                <th style="width: 200px;text-align: center;">Status</th> 

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>No booking</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Status</th>  

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/sosial-detail-app.js?v=') . rand(1,9) }}"></script>
