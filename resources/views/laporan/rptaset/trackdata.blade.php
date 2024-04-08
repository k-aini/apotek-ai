@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan lacak data</h4>
            <div class="ml-1 mb-4">
                    <button class="btn btn-primary btn-aset" data-title="aset"  data-action-url="{{ url('Rptaset') }}" >
                      Aset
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

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptaset/printTrackData')}}">
                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group">                           
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div>

                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group">                           
                            <label>Kategori</label>
                            <div class="input-group mb-3">
                                <select name="kategori" id="kategori" class="form-select " >
                                    @foreach($data as $dt)
                                        <option value="{{$dt->id}}">{{$dt->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div>

                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group">                           
                            <label>Filter Unit Tujuan</label>
                            <div class="input-group mb-3">
                                <select name="unit" id="unit" class="form-select " ></select>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div> 
                </div>

                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group"> 
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-light btn-preview-trackdata">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-inOut">Cetak PDF</button>
                                <button type="button" class="btn btn-success" onclick="exportData('xlsx')">Cetak Excel</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-12 mt-5 preview-data table-responsive" id="preview-data">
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
<script src="{{  asset('/js/sheet.js?v='.rand(1,999)) }}"></script>
@endpush