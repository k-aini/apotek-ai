$(function () {
    $(".btn-refresh").click(function () {  
        previewDataMaintenance();
        previewDataMaintenanceAtem();
        previewDataTrouble();
        previewDataTroubleMedis();
    });
    $(".btn-preview-maintenance").click(function () {
        previewDataMaintenance();
    });

    $(".btn-preview-maintenance-atem").click(function () {
        previewDataMaintenanceAtem();
    });

    $(".btn-preview-trouble").click(function () {
        previewDataTrouble();
    });
    $(".btn-preview-trouble-medis").click(function () {
        previewDataTroubleMedis();
    });
   

    $(".btn-print-maintenance").click(function () {}); 
    $(".btn-print-maintenance-atem").click(function () {}); 
    $(".btn-print-trouble").click(function () {});
    $(".btn-print-trouble-medis").click(function () {});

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

    $('.btn-maintenance-atem').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-trouble').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-atm').click(function() {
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
        url: base_url('RptSarpras/previewDataTrouble'), 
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

function previewDataTroubleMedis(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#jenis').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptSarpras/previewDataTroubleMedis'), 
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
        url: base_url('RptSarpras/previewDataMaintenance'), 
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

function previewDataMaintenanceAtem(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis       =$('#jenis').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptSarpras/previewDataMaintenanceAtem'), 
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