<form name="form_add" id="form_add" autocomplete="off" method="POST" action="{{$url}}">
    @csrf
    <input type="hidden" name="musId" id="musId" value="{{ isset($data['musId']) ? $data['musId'] : '' }}">
    <div class="row">
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Pilih Barang</label>
                <select name="musBrgId" id="musBrgId" class="form-select "></select>
            </div>
        </div>

        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nomor Pemusnahan</label>
                <input type="text" readonly class="form-control" name="musNoMusnah" id="musNoMusnah" value="{{ isset($data['musNoMusnah']) ? $data['musNoMusnah'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Pemusnahan</label>
                <input type="date" class="form-control" name="musTglMusnah" id="musTglMusnah" value="{{ isset($data['musTglMusnah']) ? $data['musTglMusnah'] : date('Y-m-d') }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" readonly class="form-control" name="musBrgKode" id="musBrgKode" value="{{ isset($data['musBrgKode']) ? $data['musBrgKode'] : '' }}" required />
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" readonly class="form-control" name="musBrgNama" id="musBrgNama" value="{{ isset($data['musBrgNama']) ? $data['musBrgNama'] : '' }}" required />
            </div>
        </div>

        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Keterangan</label>
                <textarea rows="4" class="form-control" name="musKeterangan" id="musKeterangan" placeholder="Keterangan Pemusnahan">{{ isset($data['musKeterangan']) ? $data['musKeterangan'] : '' }}</textarea>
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
<script src="{{  asset('/js/pemusnahan-form.js?v=') . rand(1,9) }}"></script>