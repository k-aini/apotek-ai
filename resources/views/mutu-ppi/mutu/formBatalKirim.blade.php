<form name="form_batalKirim" id="form_batalKirim" autocomplete="off" method="POST" action="">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data->indikator_unit_id) ? $data->indikator_unit_id : '' }}">
    <div class="table-responsive">
        <table id="tableBatalKirim" class="display">
            <thead>
                <tr>
                                <th>ID</th> 
                                <th>Unit</th>
                                <th>Nama Indikator</th>
                                <th>Bulan - Tahun</th>
                                <th>Tanggal Kirim</th>
                                <th >Aksi</th>
                                

                </tr>
            </thead>
            <tfoot>
                <tr>
                                <th>ID</th> 
                                <th>Unit</th>
                                <th>Nama Indikator</th>
                                <th>Bulan Mutu</th>
                                <th>Tanggal Kirim</th>
                                <th >Aksi</th>

                </tr>
            </tfoot>
            <tbody>
            </tbody>
        </table>
    </div>
</form>

<script src="{{  asset('/js/mutu-form-batalKirim.js?v=') . rand(1,9) }}"></script>