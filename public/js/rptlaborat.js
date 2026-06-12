$(function () {
    $(".btn-preview").click(function () {
        previewData();
    });

    $(".btn-preview-waktutunggu").click(function () {
        previewDataWaktuTunggu();
    });

    $(".btn-print").click(function () {

    });
});

function previewData(){
    var tgl_mulai = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    var filter_from = $('#filter_from').val();
    $.ajax({
        type: "GET",
        url: base_url('rptlab/previewData'),
        data: {
            "tgl_mulai": tgl_mulai, 
            "tgl_selesai": tgl_selesai,
            "filter_from": filter_from,
        },
        success: function (obj) {
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewDataWaktuTunggu(){
    var tgl_mulai_wt   = $('#tgl_mulai_wt').val();
    var tgl_selesai_wt = $('#tgl_selesai_wt').val();
    var filter_asal_wt = $('#filter_asal_wt').val();
    $.ajax({
        type: "GET",
        url: base_url('rptlab/previewDataWaktuTunggu'),
        data: {
            "tgl_mulai_wt":   tgl_mulai_wt,
            "tgl_selesai_wt": tgl_selesai_wt,
            "filter_asal_wt": filter_asal_wt,
        },
        success: function (obj) {
            $('#preview-data-waktutunggu').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function exportDataWaktuTunggu(type){
    var tgl = $('#tgl_mulai_wt').val();
    var date = new Date(tgl);
    var month = date.getMonth() + 1;
    const fileName = 'LAPORAN WAKTU TUNGGU LAB BULAN ' + month + '.' + type;
    const table = document.getElementById("tbl-waktutunggu");
    const wb = XLSX.utils.table_to_book(table);
    XLSX.writeFile(wb, fileName);
}

function exportData(type, tgl){
    var date = new Date(tgl);
    var month = date.getMonth() + 1; 
    const fileName = 'LAPORAN KUNJUNGAN LAB BULAN '+ month + '.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}