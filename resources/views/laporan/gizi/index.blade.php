@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Gizi Masuk Dan Keluar</h4>
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-info btn-stock" data-title="Stock Gizi"  data-action-url="{{ url('RptGizi/stock') }}" > Laporan Stock </button>
                    <button class="btn btn-primary btn-comstock" data-title="Laporan Comstock"  data-action-url="{{ url('RptGizi/comstock') }}" > Laporan Comstock </button>
                    <button class="btn btn-success btn-ksmart" data-title="Laporan Ks-Mart"  data-action-url="{{ url('RptGizi/pembelian') }}" > Laporan All Pembalian </button>
                    <button class="btn btn-secondary btn-ksmart" data-title="Laporan Ks-Mart"  data-action-url="{{ url('RptGizi/ksmart') }}" > Laporan Ks-Mart </button>
                    <button class="btn btn-warning btn-his_kel" data-title="History bahan keluar"  data-action-url="{{ url('RptGizi/hiskel') }}" >History Keluar</button>
            </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptGizi/printDataInOut')}}">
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
                                    <label>Status</label>
                                    <div class="input-group mb-3">
                                        <select name="status" id="status" class="form-select " required>
                                            <option value="1">Masuk</option>
                                            <option value="2">Keluar</option>
                                            <option value="3">Retur</option>
                                            <option value="4">Rusak</option>
                                        </select>
                                        
                                    </div>
                                </div>

                                <div class="form-group">                           
                                    <label>Jenis</label>
                                    <div class="input-group mb-3">
                                        <select name="jenis" id="jenis" class="form-select " required>
                                            <option value="2">Basah-Buah-Frozen</option>
                                            <option value="3">Kering</option>  
                                            <option value="1">Semua</option>                                       
                                        </select>
                                    </div>
                                </div>
                            </div>

                            

                    </div>  
                </div>

                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group"> 
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-light btn-preview-inOut">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-inOut">Cetak</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                    </div>
                    <div id="loading-inout" style="display: none; text-align: center;"> 
                         <img src="../storage/loading.gif" alt="Loading..." style="width:120px; height:auto;" />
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
<script src="{{  asset('/js/rptgizi.js?v='.rand(1,999)) }}"></script>
@endpush