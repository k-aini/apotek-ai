$(function () {

    $("#gizibahan").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getGizibahan'),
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
        templateSelection: formatSelection
    });


    $(".btn-refresh").click(function () {
        previewDataInOut();
        previewDataComstock();
        previewDataKsmart();
        previewDataStock();
        previewDataPembelian();
        previewDataHiskel();
    });
    $(".btn-preview").click(function () {
        previewData();
    });
    $(".btn-preview-inOut").click(function () {
        previewDataInOut();
    });

    $(".btn-preview-comstock").click(function () {
        previewDataComstock();
    });
    $(".btn-preview-ksmart").click(function () {
        previewDataKsmart();
    });
    $(".btn-preview-stock").click(function () {
        previewDataStock();
    });
    $(".btn-preview-pembelian").click(function () {
        previewDataPembelian();
    });
    $(".btn-preview-hiskel").click(function () {
        previewDataHiskel();
    });


    $(".btn-print").click(function () {

    });
    $(".btn-print-inOut").click(function () {

    });

    $(".btn-print-comstock").click(function () {

    });
    $(".btn-print-ksmart").click(function () {

    });
    $(".btn-print-stock").click(function () {

    });
    $(".btn-print-pembelian").click(function () {

    });
    $(".btn-print-hiskel").click(function () {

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

    $('.btn-gizi').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });

    $('.btn-mutasi-inout').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
      });

    $('.btn-comstock').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-ksmart').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-stock').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-pembelian').click(function() {
        var url = $(this).data('action-url');
        window.location.href = url;
    });

    $('.btn-his_kel').click(function() {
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
        url: base_url('RptGizi/previewData'),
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

function previewDataInOut(){
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    var status          = $('#status').val();
    var jenis           = $('#jenis').val();
    var unit = $('#previewunit').val();
    $('#loading-inout').show();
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
        },
         complete: function() {

                $('#loading-inout').hide();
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

function previewDataKsmart(){
    var tgl_mulai   = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataKsmart'),
        data: {
            "tgl_mulai"     : tgl_mulai
            , "tgl_selesai" : tgl_selesai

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
    var jenis      =$('#jenis').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataStock'),
        data: {
            "jenis"       : jenis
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

function previewDataPembelian(){
    var gizibahan      =$('#gizibahan').val();
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataPembalian'),
        data: {
            "gizibahan"       : gizibahan ,
            "tgl_mulai"       : tgl_mulai,
            "tgl_selesai"     : tgl_selesai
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

function previewDataHiskel(){
    var gizibahan       =$('#gizibahan').val();
    var tgl_mulai       = $('#tgl_mulai').val();
    var tgl_selesai     = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('RptGizi/previewDataHiskel'),
        data: {
            "gizibahan"         : gizibahan,
            "tgl_mulai"         : tgl_mulai,
            "tgl_selesai"       : tgl_selesai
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
