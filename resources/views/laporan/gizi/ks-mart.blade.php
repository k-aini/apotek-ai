@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Gizi Ke KS Mart</h4>
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-info btn-stock" data-title="Stock Gizi"  data-action-url="{{ url('RptGizi/stock') }}" > Laporan Stock </button>
                    <button class="btn btn-success btn-ksmart" data-title="Laporan Ks-Mart"  data-action-url="{{ url('RptGizi/pembelian') }}" > Laporan All Pembalian </button>
                    <button class="btn btn-secondary btn-mutasi-inout" data-title="Laporan Gizi"  data-action-url="{{ url('RptGizi') }}" > Laporan Gizi Masuk Dan Keluar </button>
                    <button class="btn btn-primary btn-comstock" data-title="Laporan Comstock"  data-action-url="{{ url('RptGizi/comstock') }}" > Laporan Comstock </button>
                    <button class="btn btn-warning btn-his_kel" data-title="History bahan keluar"  data-action-url="{{ url('RptGizi/hiskel') }}" >History Keluar</button>
            </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptGizi/printDataKsmart')}}">
                <div class="row">
                                         
                        <div class="form-group">                           
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                            </div>

                    </div>  
                </div>

                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-4">                        
                        <div class="form-group"> 
                            <div class="input-group mb-3">
                                <button type="button" class="btn btn-light btn-preview-ksmart">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-ksmart">Cetak</button>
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
<script src="{{  asset('/js/rptgizi.js?v='.rand(1,999)) }}"></script>
@endpush