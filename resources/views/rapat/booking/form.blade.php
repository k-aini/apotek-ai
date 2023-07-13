<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Jenis rapat</label>
                <select class="form-control" name="jenis_rapat" id="jenis_rapat">
                    @foreach($jenis_rapat as $val)
                    <option value="{{$val->id}}" {{ isset($data['jenis_rapat']) && $data['jenis_rapat']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Tema</label>
                <input type="text" class="form-control" name="tema" id="tema" value="{{ isset($data['tema']) ? $data['tema'] : '' }}" required  />
            </div>
        </div>

        <div class="col-sm-6 unit" style="display: none;">
            <div class="form-group mb-3">
                <label class="form-label">Unit</label>
                <select class="form-control" name="unit_id" id="unit_id">
                </select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Ruangan</label>
                
                <!-- <input type="hidden" name="id_ruangan" id="id_ruangan" value="{{ isset($data['id_ruangan']) ? $data['id_ruangan'] : '' }}">
                <select name="nama_ruangan" id="nama_ruangan" class="form-select "></select> -->

                <select class="form-control" name="id_ruangan" id="id_ruangan">
                    @foreach($ruangan as $val)
                    <option value="{{$val->id}}" {{ isset($data['id_ruangan']) && $data['id_ruangan']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Tanggal Renca Rapat</label>
                <input type="text" class="form-control calendar" name="tgl_rencana" id="tgl_rencana" value="{{ isset($data['tgl']) ? $data['tgl'] : '' }}" required />    
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jam Mulai Rapat</label>
                <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" value="{{ isset($data['jam_mulai']) ? $data['jam_mulai'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-6">
                <label class="form-label">Jam Selesai</label>
                <input type="time" class="form-control time" name="jam_selesai" id="jam_selesai" value="{{ isset($data['jam_selesai']) ? $data['jam_selesai'] : '' }}" required oninput="{{ $editdata == 0 ? 'addbooking(this.value)' : '' }}" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">PIC</label>
                <input type="text" class="form-control" name="pic" id="pic" value="{{ isset($user) ? $user : '' }}" required  />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Booking ID</label>
                <input type="text" class="form-control" name="booking_id" id="booking_id" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" readonly required />
            </div>
        </div>

    
        <div class="col-sm-12">
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-sm btn-submit">
                    Simpan
                </button>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
</form>
<script>
    var unit_id = "{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}";
</script>

<script src="{{ asset('/js/bookingrapat-form.js?v=') . rand(1,9) }}"></script>
