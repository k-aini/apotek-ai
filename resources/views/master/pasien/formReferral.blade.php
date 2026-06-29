<form name="form_referral" id="form_referral" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Kode Referral</label>
                <input type="text" 
                    class="form-control" 
                    name="id_referral" 
                    id="id_referral" 
                    value="{{ isset($data['ID']) ? $data['ID'] : ($newID ?? '') }}" 
                    readonly required />
                <small class="text-muted">*Generated otomatis oleh sistem</small>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Nama Referral</label>
                <input type="text" class="form-control" name="nama_referral" id="nama_referral" value="{{ isset($data['NAMA_DOKTER']) ? $data['NAMA_DOKTER'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tipe</label>
                <select class="form-control" name="tipe" id="tipe">
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($tipe as $val)
                        <option value="{{$val->ID}}"
                            {{ old('tipe', $data->TIPE ?? '') == $val->ID ? 'selected' : '' }}>
                            {{$val->NAMA}}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label d-flex justify-content-between">
                    Alamat Utama
                    <button type="button" class="btn btn-xxs btn-outline-success" id="add-alamat">
                        + Alamat Lain
                    </button>
                </label>
                <textarea rows="2" class="form-control" name="alamat[]" id="alamat">{{ isset($data['ALAMAT']) ? $data['ALAMAT'] : '' }}</textarea>
            </div>
        </div>

        <div id="additional-address-container">
            @if(!empty($data['ALAMAT2']))
            <div class="col-sm-12 extra-address mb-3">
                <label class="form-label d-flex justify-content-between">Alamat 2 <a href="javascript:void(0)" class="text-danger remove-field"><small>Hapus</small></a></label>
                <textarea rows="2" class="form-control" name="alamat[]">{{ $data['ALAMAT2'] }}</textarea>
            </div>
            @endif
            
            @if(!empty($data['ALAMAT3']))
            <div class="col-sm-12 extra-address mb-3">
                <label class="form-label d-flex justify-content-between">Alamat 3 <a href="javascript:void(0)" class="text-danger remove-field"><small>Hapus</small></a></label>
                <textarea rows="2" class="form-control" name="alamat[]">{{ $data['ALAMAT3'] }}</textarea>
            </div>
            @endif
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label d-flex justify-content-between">
                    No. Telp Utama
                    <button type="button" class="btn btn-xxs btn-outline-primary" id="add-telp">
                        + Telp Lain
                    </button>
                </label>
                <input type="number" class="form-control" name="no_telp[]" value="{{ isset($data['TELP']) ? $data['TELP'] : '' }}" />
            </div>
        </div>

        <div id="additional-telp-container">
            @if(isset($data['no_telp2']))
            <div class="col-sm-12 extra-telp mb-3">
                <label class="form-label d-flex justify-content-between">No. Telp 2 <a href="javascript:void(0)" class="text-danger remove-telp"><small>Hapus</small></a></label>
                <input type="text" class="form-control" name="no_telp[]" value="{{ $data['TELP2'] }}" />
            </div>
            @endif
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Klinik</label>
                <input type="text" class="form-control" name="klinik" id="klinik" value="{{ isset($data['KLINIK']) ? ($data['KLINIK']) : '' }}" />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Bank</label>
                <select class="form-select" name="bank" id="bank"></select>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">No. Rekening</label>
                <input type="number" class="form-control" name="norek" id="norek" value="{{ isset($data['NOREK']) ? ($data['NOREK']) : '' }}" />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">PIC / Penanggung Jawab</label>
                <input type="text" class="form-control" name="pic" id="pic" value="{{ isset($data['PIC']) ? ($data['PIC']) : '' }}" />
            </div>
        </div>
        

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submitReferral">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>
<script>
    var global_data_bank = "{{ $data['BANK'] ?? '' }}";
</script>
<script src="{{  asset('/js/pasien-form.js?v=') . rand(1,9) }}"></script>