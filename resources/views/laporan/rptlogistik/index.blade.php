@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Logistik</h4>
            <div class="ml-1 mb-4">
                    <button class="btn btn-primary btn-mutasi-inout" data-title="Mutasi IN/OUT"  data-action-url="{{ url('Rptlogistik/mutasi_inout') }}" >Mutasi In/Out</button>
                    <button class="btn btn-info btn-stock" data-title="Stock Logistik"  data-action-url="{{ url('Rptlogistik/stock') }}" >Laporan Stock </button>
                    <button class="btn btn-danger btn-his-masuk" data-title="Histori Masuk "  data-action-url="{{ url('Rptlogistik/hisMasuk') }}" >History Masuk </button>
                    <button class="btn btn-warning btn-his-keluar" data-title="Histori Keluar"  data-action-url="{{ url('Rptlogistik/hisKeluar') }}" >History Keluar </button>
                    <button class="btn btn-success btn-bhp" data-title="BHP Logistik"  data-action-url="{{ url('Rptlogistik/bhp_pakai') }}" >Laporan BHP </button>
                    <button class="btn btn-secondary btn-stock_keu" data-title="Stok Keuangan"  data-action-url="{{ url('Rptlogistik/stockKeu') }}" >History Bulanan</button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptlogistik/printData')}}">
                <div class="row">
                    <div class="col-sm-12"> 
                        <div class="form-group">
                            
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-12">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                <span class="input-group-text">Kategori</span>
                                <select class="form-select" name="jenis_lap" id="jenis_lap">
                                    <option value="ALL">Pilih Kategori</option>                                     
                                    <option value="ATK">ATK</option>
                                    <option value="BHP">BHP</option> 
                                    <option value="CETAKAN">CETAKAN</option>
                                </select>
                                <button type="button" class="btn btn-light btn-preview">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print">Cetak</button>
                                <button type="button" id="downloadExcel" class="btn btn-primary btn-excel">Download Excel</button>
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
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/rptlogistik.js?v='.rand(1,999)) }}"></script>
@endpush 