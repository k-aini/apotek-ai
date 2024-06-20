$(function () {
    $(".btn-refresh").click(function () {  
        previewDataMaintenance();
        previewDataTrouble();
    });
    $(".btn-preview-maintenance").click(function () {
        previewDataMaintenance();
    });
    $(".btn-preview-trouble").click(function () {
        previewDataTrouble();
    });
    $(".btn-preview-trouble-data").click(function () {
        previewDataTroubleData();
    });
    $(".btn-preview-daily").click(function () {
        previewDataDaily();
    });

    $(".btn-print-maintenance").click(function () {});
    $(".btn-print-trouble").click(function () {});
    $(".btn-print-trouble-data").click(function () {});
    $(".btn-print-daily").click(function () {})

    $('#tgl_mulai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });

    $('#tgl_selesai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });
    $('.btn-maintenance').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-trouble').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-trouble-data').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-daily').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    
    

    $("#unit").select2({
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
});

function previewDataTrouble(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#jenis').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptIT/previewDataTrouble'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"jenis"        : jenis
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

function previewDataTroubleData(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#aplikasi_id').val();
    var unit        = $('#unit').val(); 
    $.ajax({
        type: "GET",
        url: base_url('RptIT/previewDataTroubleData'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"jenis"        : jenis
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

function previewDataMaintenance(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#jenis').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptIT/previewDataMaintenance'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"jenis"        : jenis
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

function previewDataDaily(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#jenis').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptIT/previewDataDaily'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"jenis"        : jenis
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