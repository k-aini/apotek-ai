$(function () {
    $(".btn-refresh").click(function () {  
        previewDataApd();
        previewDataCuci();
        previewDataBenjam();
        previewBeliIdo();

    });
    $(".btn-preview-apd").click(function () {
        previewDataApd();
    });
    $(".btn-preview-cuci").click(function () {
        previewDataCuci();
    });
    $(".btn-preview-benjam").click(function () {
        previewDataBenjam();
    });
    $(".btn-preview-ido").click(function () {
        previewBeliIdo();
    });


    $(".btn-print-apd").click(function () {});
    $(".btn-print-cuci").click(function () {});
    $(".btn-print-benjam").click(function () {});
    $(".btn-print-ido").click(function () {});
    //apd
        $('#bulan_mulai_apd').on("selectDate", function (e) {
        });
        $('#bulan_selesai_apd').on("selectDate", function (e) {
        });
    //cuci
        $('#bulan_mulai_cuci').on("selectDate", function (e) {
        });
        $('#bulan_selesai_cuci').on("selectDate", function (e) {
        });
    //benjam
        $('#bulan_mulai_benjam').on("selectDate", function (e) {
        });
        $('#bulan_selesai_benjam').on("selectDate", function (e) {
        });
    //ido
        $('#bulan_mulai_ido').on("selectDate", function (e) {
        });
        $('#bulan_selesai_ido').on("selectDate", function (e) {
        });


    
    $("#tindakan_apd").select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getPpiTindakan'),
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

    $("#tindakan_apd").select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getPpiTindakan'),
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

function previewDataApd(){ 
    var tgl_mulai           = $('#bulan_mulai_apd').val();
    var tgl_selesai         = $('#bulan_selesai_apd').val();
    var tindakan_apd        =$('#tindakan_apd').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataApd'), 
        data: {
            "tgl_mulai"             : tgl_mulai
            , "tgl_selesai"         : tgl_selesai
            ,"tindakan_apd"         : tindakan_apd  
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

function previewDataCuci(){ 
    var tgl_mulai           = $('#bulan_mulai_cuci').val();
    var tgl_selesai         = $('#bulan_selesai_cuci').val();
    var tindakan_apd        =$('#tindakan_apd').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataCuci'), 
        data: {
             "tgl_mulai"             : tgl_mulai
            , "tgl_selesai"         : tgl_selesai
            ,"tindakan_apd"         : tindakan_apd      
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

function previewDataBenjam(){ 
    var tgl_mulai   = $('#bulan_mulai_benjam').val();
    var tgl_selesai = $('#bulan_selesai_benjam').val();
    var unit        = $('#unit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataBenjam'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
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
function previewBeliIdo(){ 
    var tgl_mulai   = $('#bulan_mulai_ido').val();
    var tgl_selesai = $('#bulan_selesai_ido').val();
    var jenis_ido       =$('#jenis_ido').val();
    $.ajax({
        type: "GET",
        url: base_url('RptLinen/previewDataIdo'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"jenis_ido"    : jenis_ido   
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