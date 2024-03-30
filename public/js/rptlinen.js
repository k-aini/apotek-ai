$(function () {
    $(".btn-refresh").click(function () {  
        previewDataMutasi();
        previewDataLinen();
    });
    $(".btn-preview-mutasi").click(function () {
        previewDataMutasi();
    });
    $(".btn-preview-linen").click(function () {
        previewDataLinen();
    });
    $(".btn-preview-stock").click(function () {
        previewDataStock();
    });

    $(".btn-print-mutasi").click(function () {});
    $(".btn-print-trouble").click(function () {});
    $(".btn-print-stock").click(function () {});

    $('#tgl_mulai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });

    $('#tgl_selesai').on("selectDate", function (e) {
        // $(".btn-preview").click();
    });
    $('.btn-mutasi').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-linen').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-stock-data').click(function() {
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


    $("#Jenis_linen").select2({
        placeholder: 'Pilih Jenis Linen',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenJenis'),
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

function previewDataLinen(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var Jenis_linen       =$('#Jenis_linen').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataLinen'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"Jenis_linen"        : Jenis_linen  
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

function previewDataStock(){ 
    var unit        = $('#unit').val(); 
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewLinenStock'), 
        data: {
             "unit"        : unit    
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

function previewDataMutasi(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var Jenis_linen       =$('#Jenis_linen').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataMutasi'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"Jenis_linen"        : Jenis_linen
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