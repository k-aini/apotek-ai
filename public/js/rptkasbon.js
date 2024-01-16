$(function () {
    $(".btn-refresh").click(function () {  
        previewData();
    });
    $(".btn-preview").click(function () {
        previewData();
    });
    $(".btn-print").click(function () {
        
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
});

function previewData(){   
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    var unit_pemohon    = $('#unit_pemohon').val();
    $.ajax({
        type: "GET",
        url: base_url('Rptkasbon/previewData'), 
        data: {
            "tgl_mulai"         : tgl_mulai
            , "tgl_selesai"     : tgl_selesai 
            , "unit_pemohon"    : unit_pemohon    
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
    var jenis      =$('#jenis').val();
    var unit = $('#previewunit').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataInOut'),  
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"status"       : status
            , "unit"        : unit
            , "jenis"       : jenis     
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


function previewDataComstock(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var waktu_makan      =$('#waktu_makan').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataComstock'),  
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            , "waktu_makan" : waktu_makan
               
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