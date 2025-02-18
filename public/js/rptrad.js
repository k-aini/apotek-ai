$(function () {
    $(".btn-preview").click(function () {
        previewData();
    });

    $(".btn-print").click(function () {
        
    });
});

function previewData(){
    var tgl_mulai = $('#tgl_mulai').val();
    var tgl_selesai = $('#tgl_selesai').val();
    $.ajax({
        type: "GET",
        url: base_url('rptrad/previewData'),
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

function exportData(type, tgl){
    var date = new Date(tgl);
    var month = date.getMonth() + 1; 
    const fileName = 'LAPORAN KUNJUNGAN RAD BULAN '+ month + '.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}