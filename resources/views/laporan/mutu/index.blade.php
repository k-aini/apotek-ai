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
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>Laporan Nilai </a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprocuci-tab" data-bs-toggle="pill" href="#pills-iconprocuci" role="tab" aria-controls="pills-iconprocuci" aria-selected="false"><i class="icofont icofont-unity-hand"></i></i>Laporan Rekap</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Laporan Jenis</a></li>       
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptMutu/printData')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="tgl_mulai" name="tgl_mulai" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Indikator</label>
                                            <div class="input-group mb-3">
                                                <select name="indikator" id="indikator" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">                        
                                        <div class="form-group">                            
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                <select name="unit" id="unit" class="form-select " ></select>                    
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
                                            <button type="button" class="btn btn-light btn-preview">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprocuci" role="tabpanel" aria-labelledby="pills-iconprocuci-tab">
                        <form name="form_print_jenis" id="form_print_jenis" autocomplete="off" target="_blank" method="GET" action="{{url('rptMutu/printDataJenis')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_jenis" name="bln_mulai_jenis" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_jenis" name="bln_selesai_jenis" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Indikator</label>
                                            <div class="input-group mb-3">
                                                <select name="tindakan_jenis" id="tindakan_jenis" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">                        
                                        <div class="form-group">                            
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                <select name="unit" id="unit" class="form-select"></select>                    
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
                                            <button type="button" class="btn btn-light btn-preview">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-jenis table-responsive"></div>
                            </div>
                        </form>
                    </div>
                <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">

                    <form name="form_print_rekap" id="form_print_rekap" autocomplete="off" target="_blank" method="GET" action="{{url('rptMutu/printDataRekap')}}">
                        <div class="row">
                            <div class="form-group">
                                <label>Filter Tanggal</label>
                                <div class="input-group mb-3">
                                    <input type="text" id="bln_mulai_rekap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_mulai_rekap" value="{{ date('m-Y') }}" required>
                                    <span class="input-group-text">S/D</span>
                                    <input type="text" id="bln_selesai_rekap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bln_selesai_rekap" value="{{ date('m-Y') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Unit</label>
                                    <div class="input-group mb-3">
                                        <select name="unit_rekap" id="unit_rekap" class="form-select"></select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">                           
                                <label>Indikator</label>
                                    <div class="input-group mb-3">
                                        <select name="indikator_rekap" id="indikator_rekap" class="form-select"></select> 
                                    </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">                           
                                <label>Jenis Indikator</label>
                                    <div class="input-group mb-3">
                                        <select name="jenis_indikator" id="jenis_indikator" class="form-select"></select> 
                                    </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <div class="input-group mb-6">
                                        <button type="button" class="btn btn-light btn-preview-rekap">Preview</button>
                                        <button type="submit" class="btn btn-danger btn-print-rekap">Cetak</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4"></div>
                            <div class="col-sm-12 mt-5 preview-data-rekap table-responsive"></div>
                        </div>
                    </form>

                    </div>
                <div class="tab-pane fade" id="pills-ido" role="tabpanel" aria-labelledby="pills-ido-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-ido">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formExIdo" data-bs-target="#form-modal">Export Ido</button>
                        </div>

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{ url('rptMutu/printDataIdo') }}">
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
            </div>
        </div>           
     </div>
</div>
    
@endsection

@push('script-default')
<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rptmutu.js?v='.rand(1,9)) }}"></script>
@endpush