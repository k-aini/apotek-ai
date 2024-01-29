<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="text" name="id" id="id" value="{{ $id}}">
    <input type="text" name="nama" id="nama" value="{{ $nama}}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Cek Perangkat</label>
                <input type="text" class="form-control" name="nama1" id="nama1" value="" required />
            </div>
        </div>
        
        
    </div>

    


    <div class="table-responsive mt-3">
        <table id="tableDetail" class="display">
            <thead>
                <tr>
                    <th style="width: 90px;text-align: center;">Kode</th>
                    <th style="text-align: center;">Nama Maintenance</th>
                </tr>
            </thead> 
            <tfoot>
                <tr>
                    <th>Kode Maintenance</th>
                    <th>Nama Maintenance</th>
                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>


    <div class="form-group">
            <button type="submit" class="btn btn-primary btn-sm btn-submit">
                Simpan
            </button>
            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                Tutup
            </button>
            <button type="button" class="btn btn-light btn-refresh-detail">Refresh</button>
    </div>

</form>

<script src="{{  asset('/js/it-maintenance-form.js?v=') . rand(1,9) }}"></script>
