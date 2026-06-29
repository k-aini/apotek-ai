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
                    
                    <button class="btn btn-secondary btn-tracking-paket">Tracking Pemberian Paket</button>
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
                                <select class="form-select" name="jenis_lap" id="jenis_lap"> </select>
                <br/><br/>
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

            {{-- TRACKING PEMBERIAN PAKET --}}
            <div id="section-tracking-paket" style="display:none; margin-top:20px;">
                <hr>
                <h6>Tracking Pemberian Paket ke Pasien</h6>
                <div class="row">
                    <div class="col-sm-5">
                        <div class="form-group">
                            <label>Filter Tanggal</label>
                            <div class="input-group mb-3">
                                <input class="form-control calendar" type="text" id="tgl_mulai_paket" value="{{ date('d-m-Y') }}">
                                <span class="input-group-text">S/D</span>
                                <input class="form-control calendar" type="text" id="tgl_selesai_paket" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <button type="button" class="btn btn-light btn-preview-paket">Preview</button>
                        <button type="button" class="btn btn-success btn-excel-paket">Download Excel</button>
                    </div>
                    <div class="col-sm-12 mt-4 preview-data-paket table-responsive"></div>
                </div>
            </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/excel/FileSaver.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/excel/xlsx.full.min.js') }}"></script>
<script src="{{  asset('/js/rptlogistik.js?v='.rand(1,999)) }}"></script>
<script>
$(function () {
    $('.btn-tracking-paket').click(function () {
        var isVisible = $('#section-tracking-paket').is(':visible');
        if (isVisible) {
            $('#section-tracking-paket').hide();
            $('#form_print').show();
        } else {
            $('#form_print').hide();
            $('#section-tracking-paket').show();
        }
    });

    $('.btn-preview-paket').click(function () {
        $.ajax({
            type: 'GET',
            url: base_url('Rptlogistik/previewTrackingPaket'),
            data: {
                tgl_mulai_paket:  $('#tgl_mulai_paket').val(),
                tgl_selesai_paket: $('#tgl_selesai_paket').val(),
            },
            success: function (obj) { $('.preview-data-paket').html(obj); },
            error:   function (e, t, err) { pharseError(e, err); },
        });
    });

    $('.btn-excel-paket').click(function () {
        var table = document.getElementById('tbl-tracking-paket');
        if (!table) { alert('Preview dulu sebelum download.'); return; }
        var wb  = XLSX.utils.book_new();
        var ws  = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, 'Tracking Paket');
        XLSX.writeFile(wb, 'Tracking_Pemberian_Paket.xlsx');
    });
});
</script>
@endpush