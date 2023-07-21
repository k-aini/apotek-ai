<form name="form_alasan" id="form_alasan" autocomplete="off"  method="POST">
    @csrf
   
    <div class="row">
        
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Alasan Di tolak :</label>
                <textarea rows="4" class="form-control"   name="alasan" id="alasan" readonly>{{ isset($data['alasan']) ? $data['alasan'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <button type="button" class="btn btn-danger btn-sm float-right" data-bs-dismiss="modal" aria-label="Close">
                    Tutup
                </button>
            </div>
        </div>
</form>

<!-- <script src="{{ asset('/js/rapat-hasil.js?v=') . rand(1,9) }}"></script> -->
