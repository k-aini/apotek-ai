$(function () {
    $(".btn-preview").click(function () {
        previewData();
    });

    $(".btn-preview-total-pas").click(function () {
        previewDataTotalPas();
    });

    $(".btn-preview-pendapatan-rad").click(function () {
        previewDataPendapatanRad();
    });

    $(".btn-print").click(function () {
        
    });

    $(".btn-excel-pendapatan-rad").click(function () {
        excelPen();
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

function previewDataTotalPas(){
    var bln_mulai      = $('#bulan_awtotal_pas').val();
    var bln_selesai    = $('#bulan_aktotal_pas').val();

    var tgl_mulai   = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptrad/previewDataTotalPas'),
        data: {
            "tgl_mulai": tgl_mulai
            , "tgl_selesai": tgl_selesai
        },
        success: function (obj) {
            $('.preview-data-total-pas').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}

function previewDataPendapatanRad(){
    var bln_mulai      = $('#bulan_awpendapatan_rad').val();
    var bln_selesai    = $('#bulan_akpendapatan_rad').val();

    var tgl_mulai   = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptrad/previewDataPendapatanRad'),
        data: {
            "tgl_mulai": tgl_mulai
            , "tgl_selesai": tgl_selesai
        },
        success: function (obj) {
            $('.preview-data-pendapatan-rad').html(obj);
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

function exportDataTotalPas(){
    var tables = document.querySelectorAll(".preview-data-total-pas table");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "LAPORAN TOTAL PASIEN" + (index + 1); 
        XLSX.utils.book_append_sheet(wb, ws, sheetName);
    });
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "LAPORAN_TOTAL_PASIEN.xlsx");
}

function excelPen() {

    var tables = document.querySelectorAll(".preview-data-pendapatan-rad");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Pendapatan Radiologi" + (index + 1); 
        XLSX.utils.book_append_sheet(wb, ws, sheetName);
    });
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Pendapatan_.xlsx");
}