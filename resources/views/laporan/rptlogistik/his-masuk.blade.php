@extends('layouts.main')

@push('style-default')
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan History Logistik Masuk</h4>
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-primary btn-logistik" data-title="logistik"  data-action-url="{{ url('Rptlogistik') }}" >Logistik</button>
                    <button class="btn btn-info btn-stock" data-title="Stock Logistik"  data-action-url="{{ url('Rptlogistik/stock') }}" >Laporan Stock </button>
                    <button class="btn btn-primary btn-mutasi-inout" data-title="Mutasi IN/OUT"  data-action-url="{{ url('Rptlogistik/mutasi_inout') }}" >Mutasi In/Out</button>
                    <button class="btn btn-success btn-bhp" data-title="Laporan Bhp"  data-action-url="{{ url('Rptlogistik/bhp_pakai') }}" >Laporan BHP </button>
                    <button class="btn btn-warning btn-his-keluar" data-title="Histori Keluar"  data-action-url="{{ url('Rptlogistik/hisKeluar') }}" >History Keluar </button>
            </div><button class="btn btn-secondary btn-stock_keu" data-title="Stok Keuangan"  data-action-url="{{ url('Rptlogistik/stockKeu') }}" >History Bulanan</button>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptlogistik/printDataHisMasuk')}}"> 
                <div class="row">
                                         
                    <div class="form-group">                                         
                        <div class="col-sm-12">  
                            <div class="form-group">                           
                                <label>Barang</label>
                                    <div class="input-group mb-3">
                                    <select class="form-control" name="logistik_masuk" id="logistik_masuk">
                                    <option value="ALL">Pilih Logistik</option>
                                    </select>
                                    </div>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group"> 
                                <label>Filter Tanggal</label>
                                <div class="input-group mb-6">
                                    <input class="form-control calendar" type="text" name="tgl_mulai_hisMas" id="tgl_mulai_hisMas" value="{{date('01-01-Y')}}" required>
                                    <span class="input-group-text">S/D</span>
                                    <input class="form-control calendar" type="text" name="tgl_selesai_hisMas" id="tgl_selesai_hisMas" value="{{date('d-m-Y')}}" required>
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
                                <br/>
                                <button type="button" class="btn btn-light btn-preview-masuk">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-masuk">Cetak</button>
                                <button type="button" id="downloadExcelHisMas" class="btn btn-primary btn-excel-hisMas">Download Excel</button>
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
<script src="{{  asset('/js/apexcharts.min.js')}}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/Rptlogistik.js?v='.rand(1,999)) }}"></script>
<script>
    document.getElementById('kategori').addEventListener('change', function() {
        this.value = this.checked ? "1" : "0";
    });
</script>
@endpush