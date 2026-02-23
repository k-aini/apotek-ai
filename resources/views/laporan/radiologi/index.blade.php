@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<div class="row">
    <div class="col-sm-12 col-xxl-12 box-col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-kunjungan-tab" data-bs-toggle="pill" href="#pills-kunjungan" role="tab" aria-controls="pills-kunjungan" aria-selected="true"><i class="icofont icofont-bubble-down"></i>Laporan Kunjungan Radiologi</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-totalpas-tab" data-bs-toggle="pill" href="#pills-totalpas" role="tab" aria-controls="pills-totalpas" aria-selected="false"><i class="icofont icofont-bubble-up"></i>Laporan Total Pasien</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-pendapatan-tab" data-bs-toggle="pill" href="#pills-pendapatan" role="tab" aria-controls="pills-pendapatan" aria-selected="false"><i class="icofont icofont-investigation"></i>Laporan Pendapatan</a></li>  
                </ul>
            </div>

            <div class="card-body megaoptions-border-space-sm">
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-kunjungan" role="tabpanel" aria-labelledby="pills-kunjungan-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('rptlab/printData')}}">
                            <div class="row">
                                <div class="col-sm-12">                        
                                    <div class="form-group">                           
                                        <label>Filter Tanggal</label>
                                        <div class="input-group mb-3">
                                            <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('d-m-Y')}}" required>
                                            <span class="input-group-text">S/D</span>
                                            <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-3">
                                            <button type="button" class="btn btn-light btn-preview">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-inOut">Cetak PDF</button>
                                            <button type="button" class="btn btn-success" onclick="exportData('xlsx', $('#tgl_mulai').val())">Cetak Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data table-responsive" id="preview-data">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-totalpas" role="tabpanel" aria-labelledby="pills-totalpas-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="#">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_awtotal_pas" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_awtotal_pas" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_aktotal_pas" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_aktotal_pas" value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-total-pas">Preview</button>
                                            {{-- <button type="submit" class="btn btn-danger btn-print-total-pas">Cetak</button> --}}
                                            <button type="button" id="downloadExcel" class="btn btn-primary" onclick="exportDataTotalPas()">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-total-pas table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-pendapatan" role="tabpanel" aria-labelledby="pills-pendapatan-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="#">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_awpendapatan_rad" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_pendapatan_rad" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_akpendapatan_rad" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_awpendapatan_rad" value="{{ date('m-Y') }}" required>
                                    </div>
                                    
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-pendapatan-rad">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-dariksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-pendapatan-rad">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-pendapatan-rad table-responsive"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/rptrad.js?v='.rand(1,999)) }}"></script>
@endpush