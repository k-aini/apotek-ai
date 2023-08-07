<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-12">
                <label class="form-label">Jenis rapat</label>
                
                <select class="form-control" name="jenis_rapat" id="jenis_rapat" readonly>
                    @foreach($jenis_rapat as $val)
                    <option value="{{$val->id}}" {{ isset($data['jenis_rapat']) && $data['jenis_rapat']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                    @endforeach
                </select>

            </div>
        </div>
       

        <div class="col-sm-6">
            <div class="form-group mb-12">
                <label class="form-label">Booking ID</label>
                <input type="text" class="form-control" name="booking_id" id="booking_id" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" readonly required />
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-12">
                <label class="form-label">Tipe Peserta Rapat</label>
                <select class="form-control" name="tipepeserta_rapat" id="tipepeserta_rapat" onchange="tipepeserta(this.value)">
                    <option value="">-----Pilih Tipe Peserta Rapat------</option>
                    <option value="1">Manajemen</option>
                    <option value="2">Manajemen & Struktural</option>
                    <option value="3">Struktural</option>
                    <option value="4">Struktural & Unit (1 Unit)</option>
                    <option value="5">Unit</option>
                    <option value="6">Pihak Luar</option>
                    <option value="7">Lainnya</option>
                </select>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group mb-12">
                <label class="form-label">Unit</label>
                <select class="form-control" name="unit_rapat" id="unit_rapat" disabled></select>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
            <label class="form-label">Peserta Rapat</label>
                <select name="peserta_rapat" id="peserta_rapat" class="form-select "></select>
            </div>
        </div>

        <!-- <div class="col-sm-6" id="pihakluarnama" style="display:none;">
            <div class="form-group mb-12">
            <label class="form-label">Nama Pihak Luar</label>
                <input type="text" name="namaluar" id="namaluar" class="form-control" placeholder="Isi nama pihak luar">
            </div>
        </div>
        <div class="col-sm-6" id="pihakluarno" style="display:none;">
            <div class="form-group mb-12">
            <label class="form-label">Nomor WA Pihak Luar</label>
                <input type="text" name="notelpluar" id="notelpluar" class="form-control" placeholder="Isi nomor pihak luar (+6281231241251)">
            </div>
        </div> -->
     </div>
     <br>
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-sm btn-submit">
                Simpan
            </button>
            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                Tutup
            </button>
            <button type="button" class="btn btn-light btn-refresh-detail">Refresh</button>
            <button type="button" class="btn btn-danger btn-delete-all">Hapus all peserta</button>
        </div>
</form>
    <div class="table-responsive mt-3">
    <table id="tableDetail" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">Kode</th>
                <th style="text-align: center;">nama Peserta</th>
                <th style="width: 90px;text-align: center;">Unit</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Kode Sub Spesialis</th>
                <th>Nama Sub Spesialis</th>
                <th>Status</th>
                <th>ID</th>
            </tr>
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>


<script src="{{ asset('/js/bookingrapat-peserta.js?v=') . rand(1,9) }}"></script>
