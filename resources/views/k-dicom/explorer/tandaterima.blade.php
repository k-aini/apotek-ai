<form name="form_tt" id="form_tt" autocomplete="off" method="POST" action="{{$url}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="ID_PACS" id="ID_PACS" value="{{ isset($data['TEMP_ID']) ? $data['TEMP_ID'] : '' }}">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">ATAS NAMA </label>
                <input type="text" class="form-control" name="TEMP_AN" id="TEMP_AN" value="{{ $data['TEMP_AN'] }}"  @if(isset($data['TEMP_AN'])) readonly @endif required/>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">TANGAL AMBIL </label>
                <input type="text" class="form-control calendar" name="TEMP_TGL_AMBIL" id="TEMP_TGL_AMBIL" value="{{ !empty($data['TEMP_TGL_AMBIL']) ? date('d-m-Y', strtotime($data['TEMP_TGL_AMBIL'])) : date('d-m-Y') }}" @if(isset($data['TEMP_TGL_AMBIL'])) readonly @endif required/>
            </div>
        </div>
        @if(isset($data['TEMP_TTD']))
        <div class="col-sm-12">
            <div id="image-container">
                <center>
                    <img src="{{ !empty($data->TEMP_TTD) ? asset("storage/ttdambil/$data->TEMP_TTD") : asset("storage/image/image-14.png") }}" border="0" class="img-rounded" style="width: 50%;" alt="Image" />
                </center>
            </div>

            <button type="button" class="btn btn-danger btn-sm btn-del-ttd">
                Hapus ttd
            </button>
        </div>
        @else
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <center><canvas id="drawPlace" name="drawPlace" style="border:1px dashed #000;"></canvas></center>
                <center><p><a class="btn btn-pill btn-danger" id="clearBtn">Clear</a></p></center>
            </div>
        </div>
        @endif
        
    </div>
    <br>

    @if(!isset($data['TEMP_TTD']))
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
    @endif
</form>
<script src="{{  asset('/js/explorer-tandaterima.js?v=') . rand(1,99) }}"></script>