@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Trouble Hardware</h4>
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-primary btn-maintenance" data-title="Laporan Manitenance"  data-action-url="{{ url('RptIT/maintenance') }}" > Laporan Maintenance </button>
                    <button class="btn btn-secondary btn-trouble-data" data-title="Laporan Trouble Data"  data-action-url="{{ url('RptIT/troubleData') }}" > Laporan Trouble Aplikasi </button>
                    <button class="btn btn-success btn-daily" data-title="Laporan Daily Activity"  data-action-url="{{ url('RptIT/daily') }}" > Laporan Daily Activity</button>
            </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptIT/printDataTrouble')}}">
                <div class="row">
                                         
                        <div class="form-group">                           
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                            </div>
                        
                    
                            <div class="col-sm-12">                        
                                <div class="form-group">                            
                                    <label>Unit</label>
                                    <div class="input-group mb-3">
                                    
                                        <select name="unit" id="unit" class="form-select " ></select> 
                                        
                                    </div>
                                </div>

                                <div class="form-group">                           
                                    <label>Jenis</label>
                                    <div class="input-group mb-3">
                                        <select name="jenis" id="jenis" class="form-select " required>
                                            <option value="ALL">ALL</option>
                                            <option value="CPU">CPU</option>
                                            <option value="MONITOR">MONITOR</option>
                                            <option value="KEYBOARD">KEYBOARD</option>
                                            <option value="UPS">UPS</option>
                                            <option value="ROUTER">ROUTER</option>  
                                            <option value="INTERNET">INTERNET</option>                                     
                                        </select>
                                    </div>
                                </div>
                            </div>

                            

                    </div>  
                </div>

                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-6">                        
                        <div class="form-group"> 
                            <div class="input-group mb-6">
                                <button type="button" class="btn btn-light btn-preview-trouble">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-trouble">Cetak</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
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
<script src="{{  asset('/js/rptit.js?v='.rand(1,999)) }}"></script>
@endpush