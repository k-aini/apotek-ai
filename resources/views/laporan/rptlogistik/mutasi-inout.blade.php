@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body"> 
            <h4>Laporan Mutasi In Logistik</h4>
            <div class="ml-1 mb-4">
                    <button class="btn btn-primary btn-logistik" data-title="logistik"  data-action-url="{{ url('Rptlogistik') }}" >Logistik</button>
                    <button class="btn btn-success btn-bhp" data-title="Bahan BHP"  data-action-url="{{ url('Rptlogistik/bhp_pakai') }}" >Laporan BHP </button>
                    <button class="btn btn-danger btn-his-masuk" data-title="Histori Masuk "  data-action-url="{{ url('Rptlogistik/hisMasuk') }}" >History Masuk </button>
                    <button class="btn btn-info btn-stock" data-title="Stock Logistik"  data-action-url="{{ url('Rptlogistik/stock') }}" >Laporan Stock </button>
                    <button class="btn btn-warning btn-his-keluar" data-title="Histori Keluar"  data-action-url="{{ url('Rptlogistik/hisKeluar') }}" >History Keluar </button>
                    <button class="btn btn-secondary btn-stock_keu" data-title="Stok Keuangan"  data-action-url="{{ url('Rptlogistik/stockKeu') }}" >History Bulanan</button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptlogistik/printDataInOut')}}">
                <div class="row">
                    <div class="col-sm-12">                        
                        <div class="form-group">                           
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                <span class="input-group-text">status</span>
                                <select name="status" id="status" class="form-select " >
                                    <option value="1">Mutasi Out</option>
                                    <option value="2">Mutasi In</option>
                                    <option value="3">Pinjam</option>
                                </select>

                                <span class="input-group-text">Unit</span>
                                <select name="unit_tujuan" id="unit_tujuan" class="form-select " >
                                    <option value="All">All</option>
                                    @foreach($unit_tujuan as $val)
                                        <option value="{{$val->id}}" {{ isset($data['nama']) && $data['nama']==$val->id ? 'selected' : '' }}>{{$val->nama}}</option>
                                    @endforeach
                                </select>
                                <span class="input-group-text">Kategori</span>
                                <select class="form-select" name="jenis_in" id="jenis_in">
                                    <option value="ALL">ALL</option>                                     
                                    <option value="ATK">ATK</option>
                                    <option value="BHP">BHP</option> 
                                    <option value="CETAKAN">CETAKAN</option>
                                </select>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">                        
                        <div class="form-group"> 
                            <button type="button" class="btn btn-light btn-preview-inout">Preview</button>
                            <button type="submit" class="btn btn-danger btn-print-inOut">Cetak</button>
                            <button type="button" id="downloadExcel" class="btn btn-primary btn-excel">Download Excel</button>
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
<script src="{{  asset('/js/excel/xlsx.full.min.js?v='.rand(1,999)) }}" ></script>
<script src="{{  asset('/js/excel/FileSaver.min.js?v='.rand(1,999)) }}"></script>

@endpush