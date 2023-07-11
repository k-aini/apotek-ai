<form name="form_notulen" id="form_notulen" autocomplete="off" enctype="multipart/form-data" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">pemimpin Rapat</label>
                <input type="text" class="form-control" name="pembicara" id="pembicara" value="{{ isset($data['pembicara']) ? $data['pembicara'] : '' }}" required  />
            </div>
        </div>
        <div class="col-sm-12" >
            <div class="form-group mb-12">
                <label class="form-label">Hasil Rapat</label>
                <input class="form-control @error('document') is-invalid @enderror" type="file" id="document" name="document" accept=".doc, .docx" required>
                @error('document')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Hasil Putusan</label>
                <textarea rows="4" class="form-control"   name="hasil_rapat" id="hasil_rapat" placeholder="keputusan">{{ isset($data['keputusan']) ? $data['keputusan'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Tindak Lanjut</label>
                <textarea rows="7"   name="tindak_lanjut" id="tindak_lanjut" placeholder="tindak_lanjut">{{ isset($data['tindak_lanjut']) ? $data['tindak_lanjut'] : '' }}</textarea>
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
                <button type="submit" class="btn btn-primary btn-sm btn-submit-notulen">
                    Simpan
                </button>
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
</form>

<script src="{{ asset('/js/rapat-notulen-form.js?v=') . rand(1,9) }}"></script>
