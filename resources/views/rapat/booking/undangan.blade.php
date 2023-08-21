<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-12">
                <label class="form-label">Jenis rapat</label>
                
                <input type="hidden" name="booking_id" id="booking_id" value="{{ isset($id) ? $id : '' }}">
                <input type="hidden" name="tanggal" id="tanggal" value="{{ isset($data['tgl']) ? $data['tgl'] : '' }}">
                <input type="hidden" name="jamawal" id="jamawal" value="{{ isset($data['jam_mulai']) ? $data['jam_mulai'] : '' }}">
                <input type="hidden" name="jamakhir" id="jamakhir" value="{{ isset($data['jam_selesai']) ? $data['jam_selesai'] : '' }}">
                <input type="hidden" name="tema" id="tema" value="{{ isset($data['tema']) ? $data['tema'] : '' }}">
                <input type="hidden" name="namaruangan" id="namaruangan" value="{{ isset($ruangan) ? $ruangan : '' }}">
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
    <br>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Undangan</label>
                <textarea rows="6" class="form-control" name="isiundangan" id="isiundangan" placeholder="Isi Undangan"></textarea>
            </div>
        </div>
        
    </div>
    <br>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>

<script src="{{ asset('/js/bookingrapat-undangan.js?v=') . rand(1,9) }}"></script>
