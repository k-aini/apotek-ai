$(function () {
    $(".btn-refresh").click(function () {  
        previewDataInOut();
    });
    $(".btn-preview").click(function () {
        previewData();
    });
    $(".btn-preview-inout").click(function () {
        previewDataInOut();
    });
    $(".btn-preview-trackdata").click(function () {
        previewTrackData();
    });
    $(".btn-preview-countdata").click(function () {
        previewCountData();
    });

    $(".btn-print").click(function () {
        
    });
    $(".btn-print-inOut").click(function () {
        
    });

    $('#tgl_mulai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });

    $('#tgl_selesai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });
    $('#status').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });

    $('.btn-aset').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });
      
    $('.btn-mutasi-inout').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });

    $('.btn-track-data').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-count-data').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $("#unit").select2({
        placeholder: 'Semua Unit',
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

    $("#unitcount").select2({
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

    $("#namabarang").select2({
        placeholder: 'Pilih Nama Barang',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangperunit'),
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

    $('#namabarang').on('select2:select', function (e) {
        $('#namabarang_hidden').val(e.params.data.name);
    });

});



function previewData(){
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    var kategori        =$('#kategori').val()
    $.ajax({
        type: "GET",
        url: base_url('Rptaset/previewData'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai 
            , "kategori"    : kategori 

        },
        success: function (obj) {
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewDataInOut(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var status      =$('#status').val();
    var unit = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptaset/previewDataInOut'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"status"       : status
            , "unit"        : unit    
        },
        success: function (obj) {
            // console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewTrackData(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var kategori      =$('#kategori').val();
    var unit = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptaset/previewTrackData'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"kategori"       : kategori
            , "unit"        : unit    
        },
        success: function (obj) {
            // console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewCountData(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var namabarang  = $('#namabarang_hidden').val();
    var unit        = $('#unitcount').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptaset/previewCountData'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"namabarang"   : namabarang
            , "unit"        : unit    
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

function exportData(type){
    const fileName = 'exported-sheet.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}