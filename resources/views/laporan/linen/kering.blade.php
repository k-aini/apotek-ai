@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Pengeringan</h4>
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-primary btn-mutasi" data-title="Laporan Mutasi"  data-action-url="{{ url('RptLinen/mutasi') }}" > Laporan Mutasi </button>
                    @if($validasi == 1)
                    <button class="btn btn-primary btn-linen" data-title="Laporan Manitenance"  data-action-url="{{ url('RptLinen/') }}" > Laporan Pembelian Linen </button>
                    <button class="btn btn-secondary btn-stock-data" data-title="Laporan Stock Unit"  data-action-url="{{ url('RptLinen/linenStock') }}" > Laporan Stock Unit </button>
                    <button class="btn btn-success btn-beli-bhp" data-title="Laporan Stock Unit"  data-action-url="{{ url('RptLinen/linenBeliBahan') }}" > Pembelian BHP </button>
                    <button class="btn btn-warning btn-cuci" data-title="Laporan Pencucian"  data-action-url="{{ url('RptLinen/linenCuci') }}" > Pencucian </button>
                    <button class="btn btn-danger btn-bhp" data-title="Laporan Habis BHP"  data-action-url="{{ url('RptLinen/linenHabisBahan') }}" > BHP Keluar </button>
                    @endif
            </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('RptLinen/printKering')}}">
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
                                    <label>Nama Mesin</label>
                                    <div class="input-group mb-3">
                                        <select name="jenis_mesin_kering" id="jenis_mesin_kering" class="form-select " ></select> 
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
                                <button type="button" class="btn btn-light btn-preview-kering">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-kering">Cetak</button>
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
<script src="{{  asset('/js/rptlinen.js?v='.rand(1,999)) }}"></script>
@endpush