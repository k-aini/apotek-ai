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
                <label class="form-label">Tipe Perhitungan</label>
                <select class="form-select" name="tipe_bonus" id="tipe_bonus" required>
                    <option value="">-- Pilih --</option>
                    <option value="nominal" {{ isset($data['TIPE_BONUS']) && $data['TIPE_BONUS']=='nominal' ? 'selected' : '' }}>Nominal</option>
                    <option value="percent" {{ isset($data['TIPE_BONUS']) && $data['TIPE_BONUS']=='percent' ? 'selected' : '' }}>Percent</option>
                </select>
            </div>
        </div>
        <!-- NOMINAL -->
       <div class="col-sm-12 {{ isset($data['TIPE_BONUS']) && $data['TIPE_BONUS']=='nominal' ? '' : 'd-none' }}" 
     id="form_nominal">

            <div class="form-group mb-3">
                <label class="form-label">Nominal</label>
                <input type="number" 
                    class="form-control" 
                    name="BONUS" 
                    id="bonus_nominal"
                    value="{{ isset($data['BONUS']) ? $data['BONUS'] : '' }}">
            </div>
        </div>

        <!-- PERCENT -->
        <!-- <div class="col-sm-12" id="form_percent" style="display:none;"> -->
        <div class="col-sm-12 {{ isset($data['TIPE_BONUS']) && $data['TIPE_BONUS']=='percent' ? '' : 'd-none' }}" id="form_percent">

            <div class="form-group mb-3">
                <label class="form-label">Percent</label>
                <div class="input-group">
                    <input type="number" 
                        class="form-control" 
                        name="percent_value" 
                        id="percent_value"
                        max="100"
                        min="0"
                        value="{{ isset($data['PERCENT_VALUE']) ? $data['PERCENT_VALUE'] : '' }}">
                    <span class="input-group-text">%</span>
                </div>
                <small class="text-muted">Maksimal 100%</small>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Maksimal Nominal</label>
                <input type="number" 
                    class="form-control" 
                    name="max_nominal" 
                    id="max_nominal"
                    placeholder="Contoh: 4000000"
                    value="{{ isset($data['MAX_NOMINAL']) ? $data['MAX_NOMINAL'] : '' }}">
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