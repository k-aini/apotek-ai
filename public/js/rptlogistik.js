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
    
    $(".btn-print").click(function () {
        
    });
    $(".btn-print-inOut").click(function () {
        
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
    $.ajax({
        type: "GET",
        url: base_url('Rptlogistik/previewDataInOut'), 
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai
            ,"status"       : status
        },
        success: function (obj) {
            $('.preview-data').html(obj);
           
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}