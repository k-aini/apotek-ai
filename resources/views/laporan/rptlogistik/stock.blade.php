@extends('layouts.main')

@push('style-default') 
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
            <h4>Laporan Stock Logistik</h4> 
            <div class="ml-1 mb-4"> 
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    <button class="btn btn-primary btn-logistik" data-title="logistik"  data-action-url="{{ url('Rptlogistik') }}" >Logistik</button>
                    <button class="btn btn-primary btn-mutasi-inout" data-title="Mutasi IN/OUT"  data-action-url="{{ url('Rptlogistik/mutasi_inout') }}" >Mutasi In/Out</button>
                    <button class="btn btn-success btn-bhp" data-title="Laporan Bhp"  data-action-url="{{ url('Rptlogistik/bhp_pakai') }}" >Laporan BHP </button>
                    <button class="btn btn-danger btn-his-masuk" data-title="Histori Masuk "  data-action-url="{{ url('Rptlogistik/hisMasuk') }}" >History Masuk </button>
                    <button class="btn btn-warning btn-his-keluar" data-title="Histori Keluar"  data-action-url="{{ url('Rptlogistik/hisKeluar') }}" >History Keluar </button>
                    <button class="btn btn-secondary btn-stock_keu" data-title="Stok Keuangan"  data-action-url="{{ url('Rptlogistik/stockKeu') }}" >History Bulanan</button>
            </div>

            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('Rptlogistik/printDataStock')}}">
                <div class="row">
                                         
                    <div class="form-group">                                         
                        <div class="col-sm-12">  
                            <div class="form-group">                           
                                <label>KATEGORI</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control" name="jenis" id="jenis">
                                            <option value="ALL">Pilih Kategori</option>                                     
                                            <option value="ATK">ATK</option>
                                            <option value="BHP">BHP</option> 
                                            <option value="CETAKAN">CETAKAN</option>
                                        </select>
                                    </div>
                            </div>
                        </div>
                         <div class="col-sm-12">  
                            <div class="form-group">                           
                                <label>Tanggal</label>
                                    <div class="input-group mb-3">
                                        <input class="form-control calendar" type="text" name="tgl_mulai" id="tgl_mulai" value="{{date('01-01-Y')}}" required>
                                        <span class="input-group-text">S/D</span>
                                        <input class="form-control calendar" type="text" name="tgl_selesai" id="tgl_selesai" value="{{date('d-m-Y')}}" required>
                                    </div>
                                </div>
                        </div>
                    </div> 
                    <div class="col-sm-12">  
                        <div class="form-group">
                            <label>STOCK </label>
                            <div class="checkbox checkbox-primary">
                                <input value="0" id="kategori" type="checkbox">
                                <label for="kategori">Tampilkan Stock 0</label>
                            </div>                           
                        </div>
                    </div>
                <div class="row">
                    <div class="col-sm-4">
                    </div>
                    <div class="col-sm-6">                        
                        <div class="form-group"> 
                            <div class="input-group mb-6">
                                <button type="button" class="btn btn-light btn-preview-stock">Preview</button>
                                <button type="submit" class="btn btn-danger btn-print-stock">Cetak</button>
                                <button type="button" id="downloadExcel" class="btn btn-primary btn-excel-stock">Download Excel</button>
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