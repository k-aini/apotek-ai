@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan BHP</h4>
            <div class="ml-1 mb-4">
                    <button class="btn btn-primary btn-logistik" data-title="logistik"  data-action-url="{{ url('Rptlogistik') }}" >Logistik</button>
                    <button class="btn btn-primary btn-mutasi-inout" data-title="Mutasi IN/OUT"  data-action-url="{{ url('Rptlogistik/mutasi_inout') }}" >Mutasi In/Out</button>
                    <button class="btn btn-info btn-stock" data-title="Stock Gizi"  data-action-url="{{ url('Rptlogistik/stock') }}" >Laporan Stock </button>
                    <button class="btn btn-danger btn-his-masuk" data-title="Histori Masuk "  data-action-url="{{ url('Rptlogistik/hisMasuk') }}" >History Masuk </button> 
                    <button class="btn btn-warning btn-his-keluar" data-title="Histori Keluar"  data-action-url="{{ url('Rptlogistik/hisKeluar') }}" > History Keluar </button>
                    <button class="btn btn-secondary btn-stock_keu" data-title="Stok Keuangan"  data-action-url="{{ url('Rptlogistik/stockKeu') }}" >History Bulanan</button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptlogistik/printDataBhp')}}">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-6">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                <button type="button" class="btn btn-light btn-preview-bhp">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-bhp">Cetak</button>
                            </div>
                        </div>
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
<script src="{{  asset('/js/rptlogistik.js?v='.rand(1,999)) }}"></script>
@endpush