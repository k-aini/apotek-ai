@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush
<style>
.highlight-red {
    background-color: red !important;
    color: white;
}
</style>
@section('content')

<div class="row">
    
	<div class="col-sm-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>Laporan APD & Cuci Tangan</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Laporan Benda Tajam</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-ido-tab" data-bs-toggle="pill" href="#pills-ido" role="tab" aria-controls="pills-ido" aria-selected="false"><i class="icofont icofont-heartbeat"></i>Laporan IDO</a></li>       
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPpi/printDataApdCuci')}}">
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
                                            <label>Jenis</label>
                                            <div class="input-group mb-3">
                                                <select name="Jenis_apd" id="Jenis_apd" class="form-select " ></select> 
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
                                            <button type="button" class="btn btn-light btn-preview-apd">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-apd">Cetak</button>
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
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPpi/printDataSejam')}}">
                            <div class="row">
                                                
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input class="form-control calendar" type="text" name="tgl_mulaisejam" id="tgl_mulaisejam" value="{{date('01-01-Y')}}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input class="form-control calendar" type="text" name="tgl_selesaisejam" id="tgl_selesaisejam" value="{{date('d-m-Y')}}" required>
                                    </div>
                                   <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Jenis</label>
                                            <div class="input-group mb-3">
                                                <select name="Jenis_sejam" id="Jenis_sejam" class="form-select " ></select> 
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
                                            <button type="button" class="btn btn-light btn-preview-sejam">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-sejam">Cetak</button>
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
                <div class="tab-pane fade" id="pills-ido" role="tabpanel" aria-labelledby="pills-ido-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-ido">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formExIdo" data-bs-target="#form-modal">Export Ido</button>
                        </div>

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPpi/printDataSejam')}}">
                            <div class="row">
                                                
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input class="form-control calendar" type="text" name="tgl_mulaiido" id="tgl_mulaiido" value="{{date('01-01-Y')}}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input class="form-control calendar" type="text" name="tgl_selesaiido" id="tgl_selesaiido" value="{{date('d-m-Y')}}" required>
                                    </div>
                                   <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Jenis</label>
                                            <div class="input-group mb-3">
                                                <select name="Jenis_sejam" id="Jenis_sejam" class="form-select " ></select> 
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
                                            <button type="button" class="btn btn-light btn-preview-ido">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-ido">Cetak</button>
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
</div>
    
@endsection

@push('script-default')
<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rptppi.js?v='.rand(1,9)) }}"></script>
@endpush