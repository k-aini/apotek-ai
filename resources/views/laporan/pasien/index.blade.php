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
                    <li class="nav-item"><a class="nav-link" id="pills-pasienRujukRi-tab" data-bs-toggle="pill" href="#pills-pasienRujukRi" role="tab" aria-controls="pills-pasien" aria-selected="false"><i class="icofont icofont-bed-patient"></i>Laporan Rujuk RI</a></li> 
                    <li class="nav-item"><a class="nav-link" id="pills-pasien-tab" data-bs-toggle="pill" href="#pills-pasien" role="tab" aria-controls="pills-pasien" aria-selected="false"><i class="icofont icofont-crutches"></i>Laporan Jumlah Pasien RJ</a></li>      
                    <li class="nav-item"><a class="nav-link" id="pills-fktp-tab" data-bs-toggle="pill" href="#pills-fktp" role="tab" aria-controls="pills-fktp" aria-selected="false"><i class="icofont icofont-crutches"></i>Laporan Jumlah Pasien FKTP</a></li>      
                    <li class="nav-item"><a class="nav-link" id="pills-baru-tab" data-bs-toggle="pill" href="#pills-baru" role="tab" aria-controls="pills-baru" aria-selected="false"><i class="icofont icofont-newspaper"></i>Laporan Pasien Baru</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-waktu-tab" data-bs-toggle="pill" href="#pills-waktu" role="tab" aria-controls="pills-waktu" aria-selected="false"><i class="icofont icofont-time"></i>Laporan Waktu Tunggu</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-summary-tab" data-bs-toggle="pill" href="#pills-summary" role="tab" aria-controls="pills-summary" aria-selected="false"><i class="icofont icofont-woman-bird"></i>Summary RJ</a></li>      
                    <li class="nav-item"><a class="nav-link" id="pills-kia-tab" data-bs-toggle="pill" href="#pills-kia" role="tab" aria-controls="pills-kia" aria-selected="false"><i class="icofont icofont-newspaper"></i>Laporan Pendapatan KIA</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-bor-tab" data-bs-toggle="pill" href="#pills-bor" role="tab" aria-controls="pills-bor" aria-selected="false"><i class="icofont icofont-bed-patient"></i>BOR Rawat Inap</a></li>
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
                                        <input type="text" id="bln_mulai_tindakan" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bln_mulai_tindakan" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_tindakan" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bln_selesai_tindakan" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Unit</label>
                                        <div class="input-group mb-3">
                                            <select name="unit_tindakan" id="unit_tindakan" class="form-select"></select>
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
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-tindakan">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="loading-tindakan" style="display: none; text-align: center;"> 
                                    <img src="../storage/loading.gif" alt="Loading..." />
                                </div>
                                <div class="col-sm-12 mt-5 preview-data-tindakan table-responsive"></div>
                            </div>
                        </form>

                    </div>
                    <div class="tab-pane fade" id="pills-pasien" role="tabpanel" aria-labelledby="pills-pasien-tab">

                        <div class="ml-1 mb-4">
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>

                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{ url('RptPasien/printDataPasienRj') }}">
                            <div class="row">
                                <div class="form-group">
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bln_mulai_rj" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bln_mulai_rj" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bln_selesai_rj" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="bln_selesai_rj" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Unit</label>
                                        <div class="input-group mb-3">
                                            <select name="unit_pasien_rj" id="unit_pasien_rj" class="form-select"></select>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                           
                                    <label>Jenis Rujukan</label>
                                    <div class="input-group mb-3">
                                        <select name="jenis_pasien" id="jenis_pasien" class="form-select"> 
                                            <option value=' ' class="form-select"> SEMUA</option>
                                            <option value='1' class="form-select"> BPJS </option>
                                            <option value='2' class="form-select"> UMUM </option>
                                            <option value='3' class="form-select"> BPJS TK </option>
                                            <option value='4' class="form-select"> JASA RAHARJA </option>
                                            <option value='5' class="form-select"> ASURANSI </option> 
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group">
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-pasienRj">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-pasienRj">Cetak</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-pasienRj">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="loading-spinner" style="display: none; text-align: center;">
                                    <img src="../storage/loading.gif" alt="Loading..." />
                                </div>
                                <div class="col-sm-12 mt-5 preview-data-pasien-rj table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-pasienRujukRi" role="tabpanel" aria-labelledby="pills-pasienRujukRi-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataRujukRi')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_mulai_rujuk_ri" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_mulai_rujuk_ri" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_selesai_rujuk_ri" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_selesai_rujuk_ri" value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                           
                                    <label>Jenis Pasien</label>
                                        <div class="input-group mb-3">
                                            <select name="jenis_pasien_rujuk" id="jenis_pasien_rujuk" class="form-select"> 
                                                <option value='' class="form-select"> SEMUA</option>
                                                <option value='1' class="form-select"> BPJS</option>
                                                <option value='2' class="form-select"> UMUM</option>
                                                <option value='3' class="form-select"> ASURANSI</option>
                                            </select>
                                        </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                           
                                    <label>Sumber Data</label>
                                        <div class="input-group mb-3">
                                            <select name="sumber_data" id="sumber_data" class="form-select"> 
                                                <option value='' class="form-select"> SEMUA</option>
                                                <option value='BRJ' class="form-select"> RUJUK DARI RJ</option>
                                                <option value='BGD' class="form-select"> RUJUK DARI IGD</option>
                                            </select>
                                        </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-rujuk-ri">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-keksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-rujuk-ri">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-rujuk-ri table-responsive"></div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-fktp" role="tabpanel" aria-labelledby="pills-fktp-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataFktp')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_fktp_start" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_fktp_start" value="{{ date('m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_fktp_end" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_fktp_end" value="{{ date('m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                            
                                    <label>FKTP</label>
                                    <div class="input-group mb-3">
                                        <select name="fktp_select" id="fktp_select" class="form-select"> 
                                            <option value=""></option>
                                            @foreach($data as $d)
                                                <option value="{{$d}}">{{$d}}</option>
                                            @endforeach
                                            {{-- <option value=""></option>
                                            <option value="Karangayu">PUSKESMAS KARANGAYU</option>
                                            <option value="Lebdosari">PUSKESMAS LEBDOSARI</option>
                                            <option value="Manyaran">PUSKESMAS MANYARAN</option>
                                            <option value="Ngemplak Simongan">PUSKESMAS NGEMPLAK SIMONGAN</option>
                                            <option value="Klinik Hutama  Medika">KLINIK HUTAMA MEDIKA</option>
                                            <option value="Klinik Harapan Prima">KLINIK PRATAMA HARAPAN MEDIKA</option>
                                            <option value="Klinik Soegijopranoto">KLINIK PRATAMA SOEGIJOPRANOTO BONGSARI</option>
                                            <option value="Klinik 24 Jam Mardi Mulya VI">KLINIK 24 JAM MARDI MULYA VI</option>
                                            <option value="Klinik Setia Husada I">KLINIK SETIA HUSADA I</option>
                                            <option value="Balai Kesehatan Lanal Semarang">BALAI KESEHATAN LANAL SEMARANG</option>
                                            <option value="Klinik LANUMAD A.YANI">KLINIK PRATAMA LANUMAD A.YANI</option>
                                            <option value="Klinik Harapan Raharja">KLINIK HARAPAN RAHARJA</option>
                                            <option value="Klinik Nayaka Husada I">KLINIK NAYAKA HUSADA I</option>
                                            <option value="Klinik Margo Husodo">KLINIK MARGO HUSODO</option>
                                            <option value="Klinik Pamularsih ">KLINIK PRATAMA PAMULARSIH</option>
                                            <option value="dr. Tri Kristiani">dr. Hj. TRI KRISTIYANI</option>
                                            <option value="dr. Yuni Astuti">dr. YUNI ASTUTI</option>
                                            <option value="dr. Muhammad  Ridwan">dr. MUHAMMAD RIDWAN</option>
                                            <option value="dr. Rosalyne">dr. ROSALYNE</option>
                                            <option value="drg. Sutanti">drg. SUTANTI</option> --}}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-fktp">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-keksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-fktp">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-fktp table-responsive"></div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-baru" role="tabpanel" aria-labelledby="pills-baru-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataBaru')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_baru_start" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bulan_baru_start" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_baru_end" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="bulan_baru_end" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                            
                                    <label>FKTP</label>
                                        <div class="input-group mb-3">
                                            <select name="poliklinik" id="poliklinik" class="form-select"> 
                                                <option value=""></option>
                                                @foreach($poli as $p)
                                                    <option value="{{$p->FMPKLINIK_ID}}">{{$p->FMPKLINIKN}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-baru">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-keksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-baru">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-baru table-responsive"></div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-waktu" role="tabpanel" aria-labelledby="pills-waktu-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataWaktu')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_waktu_start" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bulan_waktu_start" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_waktu_end" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="bulan_waktu_end" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                            
                                    <label>POLI</label>
                                        <div class="input-group mb-3">
                                            <select name="poliklinik_waktu" id="poliklinik_waktu" class="form-select"> 
                                                <option value=""></option>
                                                @foreach($poli as $p)
                                                    <option value="{{$p->FMPKLINIK_ID}}">{{$p->FMPKLINIKN}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-waktu">Preview</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-waktu">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-waktu table-responsive"></div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-summary" role="tabpanel" aria-labelledby="pills-summary-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDatasummary')}}">
                            <div class="row">
                                <div class="form-group">                           
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_summary_start" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bulan_summary_start" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_summary_end" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="bulan_summary_end" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">                            
                                    <label>POLI</label>
                                        <div class="input-group mb-3">
                                            <select name="poliklinik_summary" id="poliklinik_summary" class="form-select"> 
                                                <option value=""></option>
                                                @foreach($poli as $p)
                                                    <option value="{{$p->FMPKLINIK_ID}}">{{$p->FMPKLINIKN}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">                        
                                    <div class="form-group"> 
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-summary">Preview</button>
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-summary">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-summary table-responsive"></div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-kia" role="tabpanel" aria-labelledby="pills-kia-tab">
                        <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataKia')}}">
                            <div class="row">
                                <div class="form-group">
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="bulan_kia_start" class="datepicker-here form-control digits" data-language="en"  data-date-format="dd-mm-yyyy" name="bulan_kia_start" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="bulan_kia_end" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="bulan_kia_end" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-kia">Preview</button>
                                            <!-- <button type="submit" class="btn btn-danger btn-print-keksh">Cetak</button> -->
                                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-kia">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                                <div class="col-sm-12 mt-5 preview-data-kia table-responsive"></div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-bor" role="tabpanel" aria-labelledby="pills-bor-tab">
                        <form name="form_bor" id="form_bor" autocomplete="off" target="_blank" method="GET" action="{{url('RptPasien/printDataBor')}}">
                            <div class="row">
                                <div class="form-group">
                                    <label>Filter Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="tgl_mulai_bor" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="tgl_mulai_bor" value="{{ date('d-m-Y') }}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input type="text" id="tgl_selesai_bor" class="datepicker-here form-control digits" data-language="en" data-date-format="dd-mm-yyyy" name="tgl_selesai_bor" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label>Unit Rawat Inap (Kamar)</label>
                                    <div class="input-group mb-3">
                                        <select name="kamar_bor" id="kamar_bor" class="form-select">
                                            <option value="">-- SEMUA KAMAR --</option>
                                            @foreach($kamar as $k)
                                                <option value="{{ $k->FMKAMAR_ID }}">{{ $k->FMKAMARN }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <div class="input-group mb-6">
                                            <button type="button" class="btn btn-light btn-preview-bor">Preview</button>
                                            <button type="submit" class="btn btn-danger btn-print-bor">Cetak</button>
                                            <button type="button" class="btn btn-primary btn-excel-bor">Download Excel</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="loading-bor" style="display: none; text-align: center;">
                                    <img src="../storage/loading.gif" alt="Loading..." />
                                </div>
                                <div class="col-sm-12 mt-5 preview-data-bor table-responsive"></div>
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
<script>
$(function () {
    $("#kamar_bor").select2({
        placeholder: 'Pilih Kamar',
        allowClear: true,
        width: '100%'
    });

    $(".btn-print-bor").click(function (e) {
        var tgl_mulai   = moment($('#tgl_mulai_bor').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
        var tgl_selesai = moment($('#tgl_selesai_bor').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
        var kamar       = $('#kamar_bor').val() || '';

        var form = $('#form_bor');
        form.find('input[type="hidden"]').remove();
        form.append('<input type="hidden" name="tgl_mulai_bor" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai_bor" value="' + tgl_selesai + '">');
        if (kamar) {
            form.append('<input type="hidden" name="kamar_bor" value="' + kamar + '">');
        }
        form.submit();
    });
});
</script>
@endpush