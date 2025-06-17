@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Aset</h4>
            <div class="ml-1 mb-4">
                    <button class="btn btn-primary btn-aset" data-title="aset"  data-action-url="{{ url('Rptaset') }}" >
                      Input Aset
                    </button>
                    <button class="btn btn-primary btn-mutasi-inout" data-title="Mutasi IN/OUT"  data-action-url="{{ url('Rptaset/mutasi_inout') }}" >
                      Mutasi In/Out
                    </button>
                    <button class="btn btn-primary btn-track-data" data-title="TRACK DATA"  data-action-url="{{ url('Rptaset/trackdata') }}" >
                      Track Data
                    </button>
                    <button class="btn btn-primary btn-track-data" data-title="TRACK DATA"  data-action-url="{{ url('Rptaset/countdata') }}" >
                      Count Data
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
            </div>
            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptaset/printData')}}">
                <div class="row">
                    <div class="col-sm-5">
                        <div class="form-group">
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-12">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                <span class="input-group-text">Kategori</span>
                                <select class="form-select" name="kategori" id="kategori">
                                    <option value="ALL">Pilih Kategori</option>                                     
                                    <option value=1>MEDIS</option>
                                    <option value=2>NON MEDIS</option> 
                                </select>
                                <button type="button" class="btn btn-light btn-preview">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print">Cetak</button> 
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-12 mt-5 preview-data table-responsive">
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{  asset('/js/rptaset.js?v='.rand(1,999)) }}"></script>
@endpush