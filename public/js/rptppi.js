$(function () {
    $(".btn-refresh").click(function () {  
        previewDataMutasi();
        previewDataLinen();
        previewDataStock();
        previewBeliBahan();
        previewCuci();
        previewKering();
        previewHabisBahan();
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
    $(".btn-preview-beli-bhp").click(function () {
        previewBeliBahan();
    });
    $(".btn-preview-cuci").click(function () {
        previewCuci();
    });
    $(".btn-preview-kering").click(function () {
        previewKering();
    });
    $(".btn-preview-bhp").click(function () {
        previewHabisBahan();
    });

    $(".btn-print-mutasi").click(function () {});
    $(".btn-print-trouble").click(function () {});
    $(".btn-print-stock").click(function () {});
    $(".btn-print-beli-bhp").click(function () {});
    $(".btn-print-cuci").click(function () {});
    $(".btn-print-kering").click(function () {});
    $(".btn-print-bhp").click(function () {});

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
    $('.btn-beli-bhp').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-cuci').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-kering').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });
    $('.btn-bhp').click(function() {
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

    $("#Jenis_bhp").select2({
        placeholder: 'Pilih Bahan BHP',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenBahan'),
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

    $("#jenis_mesin_cuci").select2({
        placeholder: 'Pilih Mesin Cuci',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenMesin'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    jenis: 'cuci'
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

    $("#jenis_mesin_kering").select2({
        placeholder: 'Pilih Mesin Cuci',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getLinenMesin'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    jenis: 'kering'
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
function previewBeliBahan(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var Jenis_bhp       =$('#Jenis_bhp').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewBeliBahan'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"Jenis_bhp"    : Jenis_bhp   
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
function previewCuci(){ 
    var tgl_mulai               = $('#tgl_mulai').val();
    var tgl_selesai             = $('#tgl_selesai').val();
    var jenis_mesin_cuci        =$('#jenis_mesin_cuci').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewCuci'), 
        data: {
            "tgl_mulai"             : tgl_mulai
            , "tgl_selesai"         : tgl_selesai
            ,"jenis_mesin_cuci"     : jenis_mesin_cuci    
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
function previewKering(){ 
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var jenis_mesin_kering       =$('#jenis_mesin_kering').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewKering'), 
        data: {
            "tgl_mulai"                 : tgl_mulai
            , "tgl_selesai"             : tgl_selesai
            ,"jenis_mesin_kering"         : jenis_mesin_kering  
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
function previewHabisBahan(){ 
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    var Jenis_bhp       =$('#Jenis_bhp').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewHabisBahan'), 
        data: {
            "tgl_mulai"         : tgl_mulai
            , "tgl_selesai"     : tgl_selesai
            ,"Jenis_bhp"        : Jenis_bhp   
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