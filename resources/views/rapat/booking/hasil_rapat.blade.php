<form name="form_hasil" id="form_hasil" autocomplete="off" enctype="multipart/form-data" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">pemimpin Rapat</label>
                <input type="text" class="form-control" name="pembicara" id="pembicara" value="{{ isset($data['pembicara']) ? $data['pembicara'] : '' }}" readonly  />
            </div>
        </div>
        <br>
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Hasil Putusan</label>
                <textarea rows="4" class="form-control"   name="hasil_rapat" id="hasil_rapat" placeholder="keputusan" readonly>{{ isset($data['keputusan']) ? $data['keputusan'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Tindak Lanjut</label>
                <textarea rows="4"   class="form-control" name="tindak_lanjut" id="tindak_lanjut" placeholder="tindak_lanjut" readonly>{{ isset($data['tindak_lanjut']) ? $data['tindak_lanjut'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                
                <input type="hidden" class="form-control" name="booking_id" id="booking_id" value="{{ isset($data['id_booking']) ? $data['id_booking'] : '' }}" readonly required />
            </div>
        </div>
        <br>
        <div class="col-sm-12" >
            <div class="form-group mb-12">
                 <center><a class="btn btn-warning float-right" href="{{ url('bookingrapat/downloadNotulen/' . $data->id_booking) }}">
                <i class="icofont icofont-download"></i>Unduh Notulen</a>
                
                <a class="btn btn-primary float-right" href="{{ url('bookingrapat/download/' . $data->id_booking) }}">
                <i class="icofont icofont-download"></i>Unduh Isi Rapat</a>
                </center>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <button type="button" class="btn btn-light btn-sm float-right" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
</form>

<script src="{{ asset('/js/rapat-hasil.js?v=') . rand(1,9) }}"></script>
