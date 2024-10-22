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
    $(".btn-preview-stock").click(function () {
        previewDataStock();
    });

    $(".btn-preview-bhp").click(function () {
        previewDataBhp();
    });
    
    $(".btn-print").click(function () {
        
    });
    $(".btn-print-inOut").click(function () {
        
    });
    $(".btn-print-stock").click(function () {
        
    });

    $(".btn-print-bhp").click(function () {
        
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