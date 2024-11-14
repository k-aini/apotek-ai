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
                @if(Auth::user()->unit == 1 || Auth::user()->unit == 82)
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-stethoscope-alt"></i>Laporan Nilai </a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprocuci-tab" data-bs-toggle="pill" href="#pills-iconprocuci" role="tab" aria-controls="pills-iconprocuci" aria-selected="false"><i class="icofont icofont-unity-hand"></i></i>Laporan Rekap</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-injection-syringe"></i>Laporan Jenis</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconunit-tab" data-bs-toggle="pill" href="#pills-iconunit " role="tab" aria-controls="pills-iconunit" aria-selected="false"><i class="icofont icofont-tree-alt"></i>Laporan  Mutu Unit</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" id="pills-iconunit-tab" data-bs-toggle="pill" href="#pills-iconunit " role="tab" aria-controls="pills-iconunit" aria-selected="false"><i class="icofont icofont-tree-alt"></i>Laporan  Mutu Unit</a></li>  
                @endif     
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
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprocuci" role="tabpanel" aria-labelledby="pills-iconprocuci-tab">
                        <form name="form_print_rekap" id="form_print_rekap" autocomplete="off" target="_blank" method="GET" action="{{url('rptMutu/printDataRekap')}}">
                            <div class="row">
                                <div class="form-group">
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="tgl_mulai_rekap" name="tgl_mulai_rekap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="tgl_selesai_rekap" name="tgl_selesai_rekap" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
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
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-rekap">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-rekap table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">
                        <form name="form_print_jenis" id="form_print_jenis" autocomplete="off" target="_blank" method="GET" action="{{url('rptMutu/printDataJenis')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="tgl_mulai_jenis" name="tgl_mulai_jenis" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="tgl_selesai_jenis" name="tgl_selesai_jenis" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy"  value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Indikator</label>
                                            <div class="input-group mb-3">
                                                <select name="indikator_jenis" id="indikator_jenis" class="form-select"></select> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Jenis Indikator</label>
                                                <div class="input-group mb-3">
                                                    <select name="jenis_indikator_jenis" id="jenis_indikator_jenis" class="form-select"></select> 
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
                                            <button type="button" class="btn btn-light btn-preview-jenis">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-jenis">Cetak</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-jenis">Download Excel</button>
                                        </div> 
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-jenis table-responsive"></div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div id="container" class="col-md-12" style="display: none;">
                                        <div style="height: 350px">
                                                <div id="line-penilaian" class="apex-charts">
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> 
                    <div class="tab-pane fade" id="pills-iconunit" role="tabpanel" aria-labelledby="pills-iconunit-tab">
                        <form name="form_print_unit" id="form_print_unit" autocomplete="off" method="GET" action="/your-action-url">
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-sm-12">
                                    <label>Bulan</label>
                                        <div class="input-group mb-3">
                                            <input type="text" id="bulan_unit" name="bulan_unit" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy">
                                        </div>  
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Unit</label>
                                            <div class="input-group mb-3">
                                                @if(Auth::user()->unit == 1 || Auth::user()->unit == 82)
                                                    <select name="unit_unit" id="unit_unit" class="form-select"></select>
                                                @else
                                                    <input type="hidden" name="unit_unit" value="{{ Auth::user()->unit_mutu }}">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Indikator</label>
                                            <div class="input-group mb-3">
                                                <select name="indikator_unit" id="indikator_unit" class="form-select"></select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label>Jenis Indikator</label>
                                            <div class="input-group mb-3">
                                                <select name="jenis_indikator_unit" id="jenis_indikator_unit" class="form-select"></select>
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
                                            <button type="button" class="btn btn-light btn-preview-unit">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-unit">Cetak</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-unit">Download Excel</button> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="table-responsive">
                                    <table id="tableMain" class="display">
                                        <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>NAMA INDIKATOR MUTU</th>
                                                <th>JENIS INDIKATOR MUTU</th>
                                                <th>UNIT</th>
                                                <th>BULAN</th>
                                                <th>TAHUN</th>
                                                <th>TOTAL NUM</th>
                                                <th>TOTAL DENUM</th>
                                                <th>CAPAIAN</th>
                                                <th>AKSI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>NO</th>
                                                <th>NAMA INDIKATOR MUTU</th>
                                                <th>JENIS INDIKATOR MUTU</th>
                                                <th>UNIT</th>
                                                <th>BULAN</th>
                                                <th>TAHUN</th>
                                                <th>TOTAL NUM</th>
                                                <th>TOTAL DENUM</th>
                                                <th>CAPAIAN</th>
                                                <th>AKSI</th>
                                            </tr>
                                        </tfoot>
                                        
                                    </table>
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
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/rptmutu.js?v='.rand(1,9)) }}"></script>
@endpush

