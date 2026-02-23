<form name="form_pendukung" id="form_pendukung" autocomplete="off" enctype="multipart/form-data" method="POST" action="{{$url}}">
    @csrf
   
    <div class="row">
    <input type="hidden" class="form-control" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}" readonly required />
        <div class="col-sm-12">
            <div class="form-group mb-12">
            <label class="form-label">Bulan</label>
                    <input type="text" id="bulan_tahun" class="datepicker-here form-control digits" type="text" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_tahun" value="{{ date('m-Y') }}" required>
                    
            </div> 
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Dokumen Pendukung</label>
                <input class="form-control @error('document') is-invalid @enderror" 
                    type="file" 
                    id="document" 
                    name="document[]"  
                    accept=".pdf, .xls, .xlsx"
                    multiple 
                    required>
                @error('document')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Penanggung jawab</label>
                <input type="text" class="form-control" name="dok_pendukung_by" id="dok_pendukung_by" value="{{ Auth::user()->name }}" readonly required />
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

<script src="{{ asset('/js/mutu-uploadPendukung-form.js?v=') . rand(1,99) }}"></script>
