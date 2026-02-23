@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptlab/printData')}}">
                    <div class="row">
                        <div class="col-sm-4">
                        </div>
                        <div class="col-sm-4">                        
                            <div class="form-group">                           
                                <label>Filter Tanggal</label>
                                <div class="input-group mb-3">
                                    <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('d-m-Y')}}" required>
                                    <span class="input-group-text">S/D</span>
                                    <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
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
                                    <button type="button" class="btn btn-light btn-preview">Preview</button>
                                    <button type="submit" class="btn btn-danger btn-print-inOut">Cetak PDF</button>
                                    <button type="button" class="btn btn-success" onclick="exportData('xlsx', $('#tgl_mulai').val())">Cetak Excel</button>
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
<script src="{{  asset('/js/rptlaborat.js?v='.rand(1,999)) }}"></script>
@endpush