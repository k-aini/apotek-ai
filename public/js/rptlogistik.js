$(function () {

    $("#logistik_keluar").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getLogistik'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10
                };
                return query;
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: (params.page * 10) < data.total_count
                    }
                };
            },
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        },
        templateResult: formatResultLogistik, 
        templateSelection: formatSelection
    });

    $("#logistik_masuk").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getLogistik'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10
                };
                return query;
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: (params.page * 10) < data.total_count
                    }
                };
            },
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        },
        templateResult: formatResultLogistik, 
        templateSelection: formatSelection
    });

    $(".btn-refresh").click(function () {
        
        previewDataInOut();
    });
    $(".btn-preview").click(function () {
        previewData();
    });
    $(".btn-preview-inout").click(function () {
        previewDataInOut();
    });
    $(".btn-preview-stock").click(function () {
        previewDataStock();
    });

    $(".btn-preview-bhp").click(function () {
        previewDataBhp();
    });
    $(".btn-preview-keluar").click(function () {
        previewDataHiskeluar();
    });
    $(".btn-preview-masuk").click(function () {
        previewDataHisMasuk();
    });
    
    $(".btn-print").click(function () {
        
    });
    $(".btn-print-inOut").click(function () {
        
    });
    $(".btn-print-stock").click(function () {
        
    });

    $(".btn-print-bhp").click(function () {
        
    });
    $(".btn-print-hisMasuk").click(function () {
        
    });
    $(".btn-print-hisKeluar").click(function () {
        
    });

    $('#tgl_mulai').on("selectDate", function (e) {
        $(".btn-preview").click();
    });

    $('#tgl_selesai').on("selectDate", function (e) {
        $(".btn-preview").click();
    });
    $('#status').on("selectDate", function (e) {
        $(".btn-preview").click();
    });

    $('.btn-logistik').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });
      
    $('.btn-mutasi-inout').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });
    $('.btn-stock').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-bhp').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-his-masuk').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-his-keluar').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $("#previewunit").select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10
                };
                return query;
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.results,
                    pagination: {
                        more: (params.page * 10) < data.total_count
                    }
                };
            },
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });  


    $(".btn-excel").click(function () {
        excel();
    });

});

function previewData(){
    var tgl_mulai = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewData'), 
        data: {
            "tgl_mulai": tgl_mulai
            , "tgl_selesai": tgl_selesai

        },
        success: function (obj) {
            $('.preview-data').html(obj);
            
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}
//priview laporan in out
function previewDataInOut(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var status      =$('#status').val();
    var unit_tujuan =$('#unit_tujuan').val();
    var unit        =$('#previewunit').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataInOut'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"status"       : status
            ,"unit"         : unit
            ,"unit_tujuan"  : unit_tujuan
        },
        success: function (obj) {
            $('.preview-data').html(obj);
           
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewDataStock(){
    var jenis           =$('#jenis').val();
    var kategori        =$('#kategori').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataStock'),  
        data: {
            "jenis"             : jenis,
            "kategori"          :kategori
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewDataBhp(){
    var tgl_mulai = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataBhp'), 
        data: {
            "tgl_mulai": tgl_mulai
            , "tgl_selesai": tgl_selesai

        },
        success: function (obj) {
            $('.preview-data').html(obj);
            
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}
function previewDataHisMasuk(){
    var logistik_masuk           =$('#logistik_masuk').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataHisMasuk'),  
        data: {
            "logistik_masuk"        : logistik_masuk,
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}
function previewDataHiskeluar(){
    var logistik_keluar           =$('#logistik_keluar').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataHisKeluar'),  
        data: {
            "logistik_keluar"       : logistik_keluar,
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function excel() {
    // Ambil semua tabel di dalam elemen .preview-data
    var tables = document.querySelectorAll(".preview-data table");

    if (!tables || tables.length === 0) {
        alert('Tidak ada data untuk diunduh.');
        return;
    }

    // Buat workbook baru
    var wb = XLSX.utils.book_new();

    // Iterasi setiap tabel untuk membuat sheet
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        // Beri nama sheet sesuai dengan indeks atau nama kustom
        var sheetName = "Sheet" + (index + 1); 
        XLSX.utils.book_append_sheet(wb, ws, sheetName);
    });

    // Konversi workbook menjadi binary
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    // Fungsi untuk mengonversi string menjadi array buffer
    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }

    // Simpan file Excel menggunakan FileSaver.js
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_mutu_Unit.xlsx");
}
