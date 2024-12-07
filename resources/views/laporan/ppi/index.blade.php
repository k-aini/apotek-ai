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
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>Laporan APD </a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprocuci-tab" data-bs-toggle="pill" href="#pills-iconprocuci" role="tab" aria-controls="pills-iconprocuci" aria-selected="false"><i class="icofont icofont-unity-hand"></i></i>Laporan Cuci Tangan</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Laporan Benda Tajam</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-ido-tab" data-bs-toggle="pill" href="#pills-ido" role="tab" aria-controls="pills-ido" aria-selected="false"><i class="icofont icofont-heartbeat"></i>Laporan IDO</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-cucilengkap-tab" data-bs-toggle="pill" href="#pills-cucilengkap" role="tab" aria-controls="pills-cucilengkap" aria-selected="false"><i class="icofont icofont-fire-alt"></i>Laporan Cuci Tangan TIWI</a></li>       
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptppi/printDataApd')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_apd" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_apd" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_apd" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_apd" value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Tindakan</label>
                                            <div class="input-group mb-3">
                                                <select name="tindakan_apd" id="tindakan_apd" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">                        
                                        <div class="form-group">                            
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                <select name="unit_apd" id="unit_apd" class="form-select " ></select>                    
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-apd">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-apd">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprocuci" role="tabpanel" aria-labelledby="pills-iconprocuci-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptppi/printDataCuci')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_cuci" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_apd" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_cuci" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_apd" value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Tindakan</label>
                                            <div class="input-group mb-3">
                                                <select name="tindakan_cuci" id="tindakan_cuci" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">                        
                                        <div class="form-group">                            
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                <select name="unit_cuci" id="unit_cuci" class="form-select"></select>                    
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-cuci">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-cuci">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-cuci table-responsive"></div>
                            </div>
                        </form>
                    </div>
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                    <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptppi/printDataBenjam')}}">
                        <div class="row">
                            <div class="form-group">
                                <label>Filter Tanggal</label>
                                <div class="input-group mb-3">
                                    <input type="text" id="bln_mulai_benjam" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_benjam" value="{{ date('m-Y') }}" required>
                                    <span class="input-group-text">S/D</span>
                                    <input type="text" id="bln_selesai_benjam" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_benjam" value="{{ date('m-Y') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Unit</label>
                                    <div class="input-group mb-3">
                                        <select name="unit_benjam" id="unit_benjam" class="form-select"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="input-group mb-6">
                                        <button type="button" class="btn btn-light btn-preview-benjam">Preview</button>
                                        <button type="submit" class="btn btn-danger btn-print-benjam">Cetak</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4"></div>
                            <div class="col-sm-12 mt-5 preview-data-benjam table-responsive"></div>
                        </div>
                    </form>

                    </div>
                <div class="tab-pane fade" id="pills-ido" role="tabpanel" aria-labelledby="pills-ido-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-ido">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formExIdo" data-bs-target="#form-modal">Export Ido</button>
                        </div>

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{ url('rptppi/printDataIdo') }}">
                            <div class="row">
                                <div class="form-group">
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_ido" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_ido" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_ido" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_ido" value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>

                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group">
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-ido">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-ido">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-ido table-responsive"></div>
                            </div>
                        </form>

                </div>
                    <div class="tab-pane fade" id="pills-cucilengkap" role="tabpanel" aria-labelledby="pills-cucilengkap-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptppi/printCuciLengkap')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_cucilengkap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_cucilengkap" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_cucilengkap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_cucilengkap" value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Tindakan</label>
                                            <div class="input-group mb-3">
                                                <select name="tindakan_cucilengkap" id="tindakan_cucilengkap" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">                        
                                        <div class="form-group">                            
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                <select name="unit_cucilengkap" id="unit_cucilengkap" class="form-select"></select>                    
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-cucilengkap">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-cucilengkap">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-cucilengkap table-responsive"></div>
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