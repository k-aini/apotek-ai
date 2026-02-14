<form name="form_referralTipe" id="form_referralTipe" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Tipe Referral</label>
                <input type="text" 
                    class="form-control" 
                    name="id" 
                    id="id" 
                    value="{{ isset($data['ID']) ? $data['ID'] : ($newID ?? '') }}" 
                    readonly required />
                <small class="text-muted">*Generated otomatis oleh sistem</small>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Nama Tipe</label>
                <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['NAMA']) ? $data['NAMA'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label d-flex justify-content-between">
                    Nominal
                </label>
                <input type="number" class="form-control" name="BONUS" value="{{ isset($data['BONUS']) ? $data['BONUS'] : '' }}" />
            </div>
        </div>
        
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submitReferralTipe">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script src="{{  asset('/js/pasien-form.js?v=') . rand(1,9) }}"></script>