$(function () {
    $(".btn-refresh").click(function () {  
        previewDataKeKsh();
        previewDataDariKsh();
        previewDataTindakan();
        previewDataPasien();
        previewDataFktp();
        previewDataBaru();
        previewDataWaktu();
        previewDataSummary();

    });
    $(".btn-preview-keksh").click(function () {
        previewDataKeKsh();
    });
    $(".btn-preview-dariksh").click(function () {
        previewDataDariKsh();
    });
    $(".btn-preview-tindakan").click(function () {
        previewDataTindakan();
    });
    });
    $(".btn-preview-pasien").click(function () {
        previewDataPasien();
    });
    $(".btn-preview-pasienRj").click(function () {
        previewDataPasienRj();
    });
    $(".btn-preview-rujuk-ri").click(function () {
        previewDataRujukRi();
    });

    $(".btn-preview-fktp").click(function () {
        previewDataFktp();
    });

    $(".btn-preview-baru").click(function () {
        previewDataBaru();
    });
    $(".btn-preview-waktu").click(function () {
        previewDataWaktu();
    });
    $(".btn-preview-summary").click(function () {
        previewDataSummary();
    });


    // $(".btn-print-apd").click(function () {}); 
    $(".btn-print-keksh").click(function (e) { 
      
    });
      
    
    $(".btn-print-dariksh").click(function () {
      
    });

    $(".btn-print-tindakan").click(function () {
     
    });

    $(".btn-preview-kia").click(function () {
        previewDataKia();
    });

    $(".btn-preview-bor").click(function () {
        previewDataBor();
    });

    $(".btn-excel-bor").click(function () {
        excelBor();
    });

    $("#fktp_select").select2({
        placeholder: 'Pilih FKTP',
        allowClear: true,
        width: '100%',
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    $("#poliklinik").select2({
        placeholder: 'Pilih Poliklinik',
        allowClear: true,
        width: '100%',
        escapeMarkup: function (markup) {
            return markup;
        }
    });
    $("#poliklinik_waktu").select2({
        placeholder: 'Pilih Poliklinik',
        allowClear: true,
        width: '100%',
        escapeMarkup: function (markup) {
            return markup;
        }
    });
    $("#poliklinik_summary").select2({
        placeholder: 'Pilih Poliklinik',
        allowClear: true,
        width: '100%',
        escapeMarkup: function (markup) {
            return markup;
        }
    });
    

    $(".btn-print-pasien").click(function () {
        var bln_mulai               = $('#bln_mulai_cucilengkap').val();
        var bln_selesai             = $('#bln_selesai_cucilengkap').val();
        var tindakan_cucilengkap    = $('#tindakan_cucilengkap').val();
        var unit_cucilengkap        = $('#unit_cucilengkap').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
        form.attr('action', base_url('RptPasien/printCuciLengkap'));
    
        // Clear any previously appended hidden inputs
        form.find('input[type="hidden"]').remove();
    
        form.append('<input type="hidden" name="tgl_mulai" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai" value="' + tgl_selesai + '">');
        
        if (tindakan_cucilengkap) {
            form.append('<input type="hidden" name="tindakan_cucilengkap" value="' + tindakan_cucilengkap + '">');
        }
        if (unit_cucilengkap) {
            form.append('<input type="hidden" name="unit_cucilengkap" value="' + unit_cucilengkap + '">');
        }
    
        form.submit();
    });

    
    //rujuk ke KSH
        $('#bulan_mulai_keksh').on("selectDate", function (e) {
        });
        $('#bulan_selesai_keksh').on("selectDate", function (e) {
        });
    //rujuk dari KSH
        $('#bulan_mulai_dariksh').on("selectDate", function (e) {
        });
        $('#bulan_selesai_dariksh').on("selectDate", function (e) {
        });
    //tindakan
        $('#bulan_mulai_tindakan').on("selectDate", function (e) {
        });
        $('#bulan_selesai_tindakan').on("selectDate", function (e) {
        });


    $(".btn-excel-keksh").click(function () {
        excelKeKsh();
    });
    $(".btn-excel-dari-ksh").click(function () {
        excelDariKsh();
    });
    
    $(".btn-excel-rujuk-ri").click(function () {
        excelRujukRi();
    });
    $(".btn-excel-pasienRj").click(function () {
        excelPasienRj();
    });
    $(".btn-excel-fktp").click(function () {
        excelPasienFktp();
    });
    $(".btn-excel-baru").click(function () {
        excelPasienBaru();
    });
    $(".btn-excel-tindakan").click(function () {
        excelTindakan();
    });
    $(".btn-excel-waktu").click(function () {
        excelPasienWaktu();
    });
    $(".btn-excel-summary").click(function () {
        excelPasienSummary();
    });
    $(".btn-excel-kia").click(function () {
        excelPasienKia();
    });

    $("#unit_tindakan").select2({
        placeholder: 'Pilih Poliklinik',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getPoliklinik'),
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

    $("#unit_pasien_rj").select2({
        placeholder: 'Pilih Poliklinik',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getPoliklinik'),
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






    function previewDataKeKsh(){ 
        var bulan_mulai_keksh  = $('#bulan_mulai_keksh').val();
        var bulan_selesai_keksh = $('#bulan_selesai_keksh').val(); 
    
        var tgl_mulai = moment(bulan_mulai_keksh, 'MM-YYYY').format('YYYY-MM-01');
    
        var tgl_selesai = moment(bulan_selesai_keksh, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        $.ajax({
            type: "GET",
            url: "/RptPasien/previewDataKeKsh", 
            data: {
                "bulan_mulai_keksh": tgl_mulai,  
                "bulan_selesai_keksh": tgl_selesai 
            },
            success: function (obj) {
                $('.preview-data').html(obj);
            },
            error: function (event, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            }
        });
    }
    
    

    function previewDataDariKsh() { 
        
            var bulan_mulai_dariksh   = $('#bulan_mulai_dariksh').val();
            var bulan_selesai_dariksh = $('#bulan_selesai_dariksh').val(); 
            //dd($bulan_mulai_dariksh);
        
            var tgl_mulai           = moment(bulan_mulai_dariksh, 'MM-YYYY').format('YYYY-MM-01');
        
            var tgl_selesai         = moment(bulan_selesai_dariksh, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
            var jenis_rujukan       = $('#jenis_rujukan').val();
        
            $.ajax({
                type: "GET",
                url: "/RptPasien/previewDataDariKsh", 
                data: {
                    "bulan_mulai_dariksh"     : tgl_mulai,  
                    "bulan_selesai_dariksh"   : tgl_selesai,
                    "jenis_rujukan"         : jenis_rujukan 
                },
                success: function (obj) {
                    $('.preview-data-dari-ksh').html(obj);
                },
                error: function (event, textStatus, errorThrown) {
                    console.error("Error:", textStatus, errorThrown);
                }
            });
    }



    function previewDataTindakan() {
        var bln_mulai       = $('#bln_mulai_tindakan').val();
        var bln_selesai     = $('#bln_selesai_tindakan').val();
        var unit_tindakan   = $('#unit_tindakan').val();

        var tgl_mulai = moment(bln_mulai, 'DD-MM-YYYY').format('YYYY-MM-DD');
        var tgl_selesai = moment(bln_selesai, 'DD-MM-YYYY').format('YYYY-MM-DD');
        $('#loading-tindakan').show();
        $.ajax({
            type: "GET",
            url: base_url('RptPasien/previewDataTindakan'),
            data: {
                "bln_mulai_tindakan"    : tgl_mulai,
                "bln_selesai_tindakan"  : tgl_selesai,
                "unit_tindakan"         : unit_tindakan
            },
            success: function (response) {
                console.log(response);
                $('.preview-data-tindakan').html(response);
            },
            error: function (event, textStatus, errorThrown) {
                console.log('Error:', errorThrown);
            },
            complete: function() {
            
                $('#loading-tindakan').hide();
            }
        });
    }




    function previewDataPasienRj() {
        var bln_mulai           = $('#bln_mulai_rj').val();
        var bln_selesai         = $('#bln_selesai_rj').val();
        var unit_pasien_rj      = $('#unit_pasien_rj').val();
        var jenis_pasien        = $('#jenis_pasien').val();

        var tgl_mulai = moment(bln_mulai, 'DD-MM-YYYY').format('YYYY-MM-DD');
        var tgl_selesai = moment(bln_selesai, 'DD-MM-YYYY').format('YYYY-MM-DD');

        // Show loading indicator
        $('#loading-spinner').show();

        $.ajax({
            type: "GET",
            url: base_url('RptPasien/previewDataPasienRj'),
            data: {
                "bln_mulai_rj"          : tgl_mulai,
                "bln_selesai_rj"        : tgl_selesai,
                "unit_pasien_rj"        : unit_pasien_rj,
                "jenis_pasien"          : jenis_pasien
            },
            success: function (response) {
                console.log(response);
                $('.preview-data-pasien-rj').html(response);
            },
            error: function (event, textStatus, errorThrown) {
                console.log('Error:', errorThrown);
            },
            complete: function() {
            
                $('#loading-spinner').hide();
            }
        });
    }

    function previewDataRujukRi(){ 
        var bulan_mulai_rujuk_ri    = $('#bulan_mulai_rujuk_ri').val();
        var bulan_selesai_rujuk_ri  = $('#bulan_selesai_rujuk_ri').val();
        var jenis_pasien_rujuk      = $('#jenis_pasien_rujuk').val(); 
        var sumber_data             = $('#sumber_data').val();

        var tgl_mulai   = moment(bulan_mulai_rujuk_ri, 'MM-YYYY').format('YYYY-MM-01');
    
        var tgl_selesai = moment(bulan_selesai_rujuk_ri, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        $.ajax({
            type: "GET",
            url: "/RptPasien/previewDataRujukRi", 
            data: {
                "bulan_mulai_rujuk_ri"  : tgl_mulai,  
                "bulan_selesai_rujuk_ri": tgl_selesai,
                "jenis_pasien_rujuk"    : jenis_pasien_rujuk,
                "sumber_data"           : sumber_data

            },
            success: function (obj) {
                $('.preview-data-rujuk-ri').html(obj);
            },
            error: function (event, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            }
        });
    }





function previewDataPasien(){ 
    var bln_mulai               = $('#bln_mulai_cucilengkap').val();
    var bln_selesai             = $('#bln_selesai_cucilengkap').val();
    var tindakan_cucilengkap    = $('#tindakan_cucilengkap').val();
    var unit_cucilengkap        = $('#unit_cucilengkap').val();


    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').format('YYYY-MM-DD');
    $.ajax({
        type: "GET",
        url: base_url('RptPasien/previewDataCucilengkap'), 
        data: {
            "tgl_mulai"             : tgl_mulai,
            "tgl_selesai"           : tgl_selesai,
            "tindakan_cucilengkap"  : tindakan_cucilengkap, 
            "unit_cucilengkap"      : unit_cucilengkap 
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data-cucilengkap').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            console.error('Error: ', errorThrown);
        }
    });
}

function previewDataFktp(){ 
    var bulan_fktp_start    = $('#bulan_fktp_start').val();
    var bulan_fktp_end      = $('#bulan_fktp_end').val();
    var fktp                = ($('#fktp_select').val() == null) ? '' : $('#fktp_select').val();
    
    var tgl_mulai   = moment(bulan_fktp_start, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bulan_fktp_end, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: "/RptPasien/previewDataFktp", 
        data: {
            "bulan_fktp_start"  : tgl_mulai,  
            "bulan_fktp_end"    : tgl_selesai,
            "fktp"              : fktp
        },
        beforeSend   : function()
        {
            $(".preview-data-fktp").html('');
            $(".preview-data-fktp").html('<div align="center"><img src="../storage/loading.gif" width="45" height="45"></div>');
        },
        success: function (obj) {
            $('.preview-data-fktp').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            // console.error("Error:", textStatus, errorThrown);
        }
    });
}

function previewDataBaru(){ 
    var bulan_baru_start    = $('#bulan_baru_start').val();
    var bulan_baru_end      = $('#bulan_baru_end').val();
    var poliklinik          = ($('#poliklinik').val() == null) ? '' : $('#poliklinik').val();

    $.ajax({
        type: "GET",
        url: "/RptPasien/previewDataBaru", 
        data: {
            "bulan_baru_start"  : bulan_baru_start,  
            "bulan_baru_end"    : bulan_baru_end,
            "poliklinik"        : poliklinik
        },
        beforeSend   : function()
        {
            $(".preview-data-baru").html('');
            $(".preview-data-baru").html('<div align="center"><img src="../storage/loading.gif" width="45" height="45"></div>');
        },
        success: function (obj) {
            $('.preview-data-baru').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            // console.error("Error:", textStatus, errorThrown);
        }
    });
}

function previewDataWaktu(){ 
    var bulan_waktu_start    = $('#bulan_waktu_start').val();
    var bulan_waktu_end      = $('#bulan_waktu_end').val();
    var poliklinik          = ($('#poliklinik_waktu').val() == null) ? '' : $('#poliklinik_waktu').val();

    $.ajax({
        type: "GET",
        url: "/RptPasien/previewDataWaktu", 
        data: {
            "bulan_waktu_start"  : bulan_waktu_start,  
            "bulan_waktu_end"    : bulan_waktu_end,
            "poliklinik"        : poliklinik
        },
        beforeSend   : function()
        {
            $(".preview-data-waktu").html('');
            $(".preview-data-waktu").html('<div align="center"><img src="../storage/loading.gif" width="45" height="45"></div>');
        },
        success: function (obj) {
            $('.preview-data-waktu').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
        }
    });
}

function previewDataSummary(){ 
    var bulan_summary_start    = $('#bulan_summary_start').val();
    var bulan_summary_end      = $('#bulan_summary_end').val();
    var poliklinik          = ($('#poliklinik_summary').val() == null) ? '' : $('#poliklinik_summary').val();

    $.ajax({
        type: "GET",
        url: "/RptPasien/previewDataSummary", 
        data: {
            "bulan_summary_start"  : bulan_summary_start,  
            "bulan_summary_end"    : bulan_summary_end,
            "poliklinik"        : poliklinik
        },
        beforeSend   : function()
        {
            $(".preview-data-summary").html('');
            $(".preview-data-summary").html('<div align="center"><img src="../storage/loading.gif" width="45" height="45"></div>');
        },
        success: function (obj) {
            $('.preview-data-summary').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
        }
    });
}

function previewDataKia(){ 
    var bulan_kia_start    = $('#bulan_kia_start').val();
    var bulan_kia_end      = $('#bulan_kia_end').val();

    $.ajax({
        type: "GET",
        url: "/RptPasien/previewDataKia", 
        data: {
            "bulan_kia_start"  : bulan_kia_start,  
            "bulan_kia_end"    : bulan_kia_end,
        },
        beforeSend   : function()
        {
            $(".preview-data-kia").html('');
            $(".preview-data-kia").html('<div align="center"><img src="../storage/loading.gif" width="45" height="45"></div>');
        },
        success: function (obj) {
            $('.preview-data-kia').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            // console.error("Error:", textStatus, errorThrown);
        }
    });
}

function excelKeKsh() {

    var tables = document.querySelectorAll(".preview-data table");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Mutu" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Rujukan_KeKSH.xlsx");
}
function excelDariKsh() {

    var tables = document.querySelectorAll(".preview-data-dari-ksh table");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Mutu" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Rujukan_Dari_KSH.xlsx");
}

function excelRujukRi() {

    var tables = document.querySelectorAll(".preview-data-rujuk-ri");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Rujukan" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Rujukan_RI_.xlsx");
}

function excelPasienRj() {

    var tables = document.querySelectorAll(".preview-data-pasien-rj");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Pasien RJ" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Pasien_RJ_.xlsx");
}


function excelPasienFktp() {

    var tables = document.querySelectorAll(".preview-data-fktp");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Pasien FKTP" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Pasien_FKTP_.xlsx");
}

function excelPasienBaru() {

    var tables = document.querySelectorAll(".preview-data-baru");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Pasien Baru" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Pasien_Baru_.xlsx");
}

function excelTindakan() {

    var tables = document.querySelectorAll(".preview-data-tindakan");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Tindakan" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Tindakan_KSH.xlsx");
}


function exportData(type){
    const fileName = 'exported-sheet.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}

function excelPasienWaktu() {

    var tables = document.querySelectorAll(".preview-data-waktu");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Waktu Tunggu Pasien" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Waktu_Tunggu.xlsx");
}

function excelPasienSummary() {

    var tables = document.querySelectorAll(".preview-data-summary");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Summary Pasien" + (index + 1); 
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_summary_RJ.xlsx");
}

function excelPasienKia() {

    var tables = document.querySelectorAll(".preview-data-kia");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);

        var sheetName = "Pendapatan KIA" + (index + 1);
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_Pendapatan_KIA.xlsx");
}

function previewDataBor() {
    var tgl_mulai   = $('#tgl_mulai_bor').val();
    var tgl_selesai = $('#tgl_selesai_bor').val();
    var kamar       = ($('#kamar_bor').val() == null) ? '' : $('#kamar_bor').val();

    var start = moment(tgl_mulai, 'DD-MM-YYYY').format('YYYY-MM-DD');
    var end   = moment(tgl_selesai, 'DD-MM-YYYY').format('YYYY-MM-DD');

    $('#loading-bor').show();

    $.ajax({
        type: "GET",
        url: base_url('RptPasien/previewDataBor'),
        data: {
            "tgl_mulai_bor"   : start,
            "tgl_selesai_bor" : end,
            "kamar_bor"       : kamar
        },
        success: function (response) {
            $('.preview-data-bor').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        },
        complete: function () {
            $('#loading-bor').hide();
        }
    });
}

function excelBor() {
    var tables = document.querySelectorAll(".preview-data-bor table");
    if (!tables || tables.length === 0) {
        alert('No data available to download.');
        return;
    }
    var wb = XLSX.utils.book_new();
    tables.forEach(function (table, index) {
        var ws = XLSX.utils.table_to_sheet(table);
        var sheetName = "BOR RI" + (index + 1);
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_BOR_Rawat_Inap.xlsx");
}