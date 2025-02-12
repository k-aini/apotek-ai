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
                    <li class="nav-item"><a class="nav-link active" id="pills-keksh-tab" data-bs-toggle="pill" href="#pills-keksh" role="tab" aria-controls="pills-keksh" aria-selected="true"><i class="icofont icofont-bubble-down"></i>Laporan Rujukan Ke KSH</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-dariksh-tab" data-bs-toggle="pill" href="#pills-dariksh" role="tab" aria-controls="pills-dariksh" aria-selected="false"><i class="icofont icofont-bubble-up"></i>Laporan Rujuk Dari KSH</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-tindakan-tab" data-bs-toggle="pill" href="#pills-tindakan" role="tab" aria-controls="pills-tindakan" aria-selected="false"><i class="icofont icofont-investigation"></i>Laporan Tindakan</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-pasien-tab" data-bs-toggle="pill" href="#pills-pasien" role="tab" aria-controls="pills-pasien" aria-selected="false"><i class="icofont icofont-crutches"></i>Laporan Jumlah Pasien</a></li>      
                </ul>
            </div>
            <div class="card-body megaoptions-border-space-sm">

                <div class="tab-content" id="pills-icontabContent">

                    <div class="tab-pane fade show active" id="pills-keksh" role="tabpanel" aria-labelledby="pills-keksh-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataKeKsh')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_mulai_keksh" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_mulai_keksh" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_selesai_keksh" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_selesai_keksh" value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-keksh">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-keksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-keksh">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-dariksh" role="tabpanel" aria-labelledby="pills-dariksh-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataDariKsh')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_mulai_dariksh" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_mulai_dariksh" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_selesai_dariksh" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_selesai_dariksh" value="{{ date('m-Y') }}" required>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">                           
                                            <label>Jenis Rujukan</label>
                                            <div class="input-group mb-3">
                                                <select name="jenis_rujukan" id="jenis_rujukan" class="form-select"> 
                                                    <option value='' class="form-select">  SEMUA RUJUKAN</option>
                                                    <option value='1' class="form-select"> RUJUK INTERNAL</option>
                                                    <option value='3' class="form-select"> RUJUK BALIK</option>
                                                    <option value='2' class="form-select"> RUJUK EXTERNAL</option>
                                                    <option value='4' class="form-select"> KONSUL INTERNAL</option> 
                                                </select>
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
                                            <button type="button" class="btn btn-light btn-preview-dariksh">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-dariksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-dari-ksh">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-dari-ksh table-responsive"></div>
                            </div>
                        </form>
                    </div>
                     <div class="tab-pane fade" id="pills-tindakan" role="tabpanel" aria-labelledby="pills-tindakan-tab">

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataTindakan')}}">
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
                                            <button type="button" class="btn btn-light btn-preview-tindakan">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-tindakan">Cetak</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-benjam table-responsive"></div>
                            </div>
                        </form>

                    </div>
                    <div class="tab-pane fade" id="pills-pasien" role="tabpanel" aria-labelledby="pills-pasien-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh-ido">Refresh</button>
                            <button class="btn btn-warning" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="ppi/formExIdo" data-bs-target="#form-modal">Export Ido</button>
                        </div>

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{ url('RptPasien/printDataIdo') }}">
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
                                            <button type="button" class="btn btn-light btn-preview-pasien">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-pasien">Cetak</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-pasien">Download Excel</button>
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
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/rpt-lap-pasien.js?v='.rand(1,9)) }}"></script>
@endpush