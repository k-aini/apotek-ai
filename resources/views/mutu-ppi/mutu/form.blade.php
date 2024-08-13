<form name="form_baru" id="form_baru" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="mb-3">
                    <label class="form-label">Unit<small>(wajib)</small></label>
                        @if (Auth::user()->unit == 1||Auth::user()->unit == 70)
                    <select class="form-control" name="unit_id" id="unit_id">
                        <option value="">-- Pilih Unit --</option>
                    @foreach($unit as $val)
                        <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['unit_id']) && $data['unit_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                    @endforeach
                </select>
                @else
                    <input type="hidden" class="form-control" name="unit_id" id="unit_id" value="{{ Auth::user()->unit }}" readonly required />
                    <input type="text" class="form-control" name="unit_nama" id="unit_nama" value="{{ Auth::user()->unit_name }}" readonly required />
                @endif
            </div>
        </div>
        <div class="col-sm-6 tindakan">
            <div class="form-group mb-3">
                <label class="form-label">Jenis MUTU</label>
                <select class="form-control" name="jenis_id" id="jenis_id">
                    <option value="">-- Pilih Jenis Indikator --</option>
                    @foreach($jenis as $val)
                        <option id="option-{{ $val->id }}" value="{{ $val->id }}" {{ isset($data['jenis_id']) && $data['jenis_id'] == $val->id ? 'selected' : '' }}>{{ $val->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Judul Indikator</label>
                    <input type="text" class="form-control" name="nama" id="nama" value="{{ isset($data['nama']) ? $data['nama'] : ''}} "  required />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tujuan</label>
                <textarea rows="2" class="form-control" name="tujuan" id="tujuan">{{ isset($data['tujuan']) ? $data['tujuan'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Definisi</label>
                <textarea rows="2" class="form-control" name="definisi" id="definisi" placeholder="Definisi">{{ isset($data['definisi']) ? $data['definisi'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Inklusi</label>
                <textarea rows="2" class="form-control" name="inklusi" id="inklusi" placeholder="Inklusi">{{ isset($data['inklusi']) ? $data['inklusi'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Eksklusi</label>
                <textarea rows="2" class="form-control" name="eksklusi" id="eksklusi" placeholder="Eksklusi">{{ isset($data['eksklusi']) ? $data['eksklusi'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Numerator</label>
                <textarea rows="2" class="form-control" name="numerator" id="numerator" placeholder="Numerator">{{ isset($data['num']) ? $data['num'] : '' }}</textarea>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Denumerator</label>
                <textarea rows="2" class="form-control" name="denumerator" id="denumerator" placeholder="Denumerator">{{ isset($data['denum']) ? $data['denum'] : '' }}</textarea>
            </div>
        </div>
        
        <div class="col-sm-6">  
            <div class="form-group">                           
                <label>Frekuensi</label>
                    <div class="input-group mb-3">
                        <select name="frekuensi" id="frekuensi" class="form-select " required>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>  
                            <option value="Bulanan">Bulanan</option>
                            <option value="Tahunan">Tahunan</option>                                       
                        </select>
                    </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Periode Analisa</label>
                <input type="number" class="form-control" name="periode_analisa" id="periode_analisa" value="{{ isset($data['periode_analisa']) ? $data['periode_analisa'] : '' }}" required />

            </div>
        </div>
        <div class="col-sm-6">  
            <div class="form-group">                           
                <label>Tipe Indikator</label>
                    <div class="input-group mb-3">
                        <select class="form-control" name="tipe_id" id="tipe_id">
                                @foreach($tipe as $val)
                            <option value="{{$val->id}}">{{$val->nama}}</option>
                                @endforeach
                        </select>
                    </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Sumber Data</label>
                <input type="text" class="form-control" name="sumber_data" id="sumber_data" placeholder="Sumber Data" value="{{ isset($data['sumber_data']) ? $data['sumber_data'] : '' }}"  required />

            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Penanggung Jawab</label>
                <input type="text" class="form-control" name="nama_pj" id="nama_pj" placeholder="Penanggung Jawab" value="{{ isset($data['nama_pj']) ? $data['nama_pj'] : '' }}"  required />

            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-4">
                <label class="form-label">Standar</label>
                <input type="text" class="form-control" name="standar" id="standar" placeholder="Standar" value="{{ isset($data['standar']) ? $data['standar'] : '' }}"  required />

            </div>
        </div>
    </div>
    <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Status</label>
                <select class="form-control" name="stat" id="stat">
                    @foreach($stat as $val)
                    <option value="{{$val}}" {{ isset($data['stat']) && $data['stat']==$val ? 'selected' : '' }}>{{$val}}</option>
                    @endforeach
                </select>
            </div>
        </div>

    <div class="form-group">
         <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>

<script>
    var unit_id = "{{ isset($data['unit_id']) ? $data['unit_id'] : '' }}";  
</script>
<script src="{{  asset('/js/mutu-formAdd.js?v=') . rand(1,9) }}"></script>