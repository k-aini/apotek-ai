$(function () {
    $(".btn-refresh").click(function () {  
        previewDataApd();
        previewDataCuci();
        previewDataBenjam();
        previewDataIdo();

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
        previewDataIdo();
    });
    $(".btn-preview-cucilengkap").click(function () {
        previewDataCucilengkap();
    });

    $(".btn-excel-ido").click(function () {
        excelIdo();
    });


    // $(".btn-print-apd").click(function () {}); 
    $(".btn-print-apd").click(function () {
        var bln_mulai = $('#bln_mulai_apd').val() || '';
        var bln_selesai = $('#bln_selesai_apd').val() || '';
        var tindakan_apd = $('#tindakan_apd').val() || ''; 
        var unit_apd = $('#unit_apd').val() || '';
    
        // Konversi format tanggal
        var tgl_mulai = bln_mulai ? moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01') : '';
        var tgl_selesai = bln_selesai ? moment(bln_selesai, 'MM-YYYY').format('YYYY-MM-DD') : '';
    
        // Buat URL dengan parameter yang sesuai
        var url = `${base_url('rptppi/printDataApd')}?tgl_mulai=${tgl_mulai}&tgl_selesai=${tgl_selesai}&tindakan_apd=${tindakan_apd}&unit_apd=${unit_apd}`;
        
        window.open(url, '_blank');
    });
    
    
    
    $(".btn-print-cuci").click(function () {
        var bln_mulai = $('#bln_mulai_cuci').val();
        var bln_selesai = $('#bln_selesai_cuci').val();
        var tindakan_cuci = $('#tindakan_cuci').val();
        var unit_cuci = $('#unit_cuci').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
        form.attr('action', base_url('rptppi/printDataCuci'));
    
        // Clear any previously appended hidden inputs
        form.find('input[type="hidden"]').remove();
    
        form.append('<input type="hidden" name="tgl_mulai" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai" value="' + tgl_selesai + '">');
        
        if (tindakan_cuci) {
            form.append('<input type="hidden" name="tindakan_cuci" value="' + tindakan_cuci + '">');
        }
        if (unit_cuci) {
            form.append('<input type="hidden" name="unit_cuci" value="' + unit_cuci + '">');
        }
    
        form.submit();
    });

    $(".btn-print-benjam").click(function () {
        var bln_mulai = $('#bln_mulai_benjam').val();
        var bln_selesai = $('#bln_selesai_benjam').val();
        var unit_benjam = $('#unit_benjam').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
        form.attr('action', base_url('rptppi/printDataBenjam'));
    
        // Clear any previously appended hidden inputs
        form.find('input[type="hidden"]').remove();
    
        form.append('<input type="hidden" name="tgl_mulai" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai" value="' + tgl_selesai + '">');
       
        if (unit_benjam) {
            form.append('<input type="hidden" name="unit_benjam" value="' + unit_benjam + '">');
        }
    
        form.submit();
    });

    $(".btn-print-ido").click(function () {
        var bln_mulai = $('#bln_mulai_ido').val();
        var bln_selesai = $('#bln_selesai_ido').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
       
        form.find('input[type="hidden"]').remove();
    
        form.append('<input type="hidden" name="tgl_mulai" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai" value="' + tgl_selesai + '">');
       
    
        form.submit();
    });

    $(".btn-print-cucilengkap").click(function () {
        var bln_mulai               = $('#bln_mulai_cucilengkap').val();
        var bln_selesai             = $('#bln_selesai_cucilengkap').val();
        var tindakan_cucilengkap    = $('#tindakan_cucilengkap').val();
        var unit_cucilengkap        = $('#unit_cucilengkap').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
        form.attr('action', base_url('rptppi/printCuciLengkap'));
    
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

    // $(".btn-print-ido").click(function () {
        
    // });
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
        placeholder: 'Pilih tindakan',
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

    $("#tindakan_cuci").select2({
        placeholder: 'Pilih Tindakan',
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

    $("#tindakan_cucilengkap").select2({
        placeholder: 'Pilih Tindakan',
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

    $("#unit_apd").select2({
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

    $("#unit_cuci").select2({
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

    $("#unit_benjam").select2({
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

    $("#unit_cucilengkap").select2({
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

function previewDataApd(){ 
    var bln_mulai = $('#bln_mulai_apd').val();
    var bln_selesai = $('#bln_selesai_apd').val();
    var tindakan_apd = $('#tindakan_apd').val();
    var unit_apd = $('#unit_apd').val();


    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').format('YYYY-MM-DD');
    $.ajax({
        type: "GET",
        url: base_url('rptppi/previewDataApd'), 
        data: {
            "tgl_mulai"     : tgl_mulai,
            "tgl_selesai"   : tgl_selesai,
            "tindakan_apd"  : tindakan_apd, 
            "unit_apd"      : unit_apd 
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            console.error('Error: ', errorThrown);
        }
    });
}

function previewDataCuci() { 
    var bln_mulai = $('#bln_mulai_cuci').val();
    var bln_selesai = $('#bln_selesai_cuci').val();
    var tindakan_apd = $('#tindakan_cuci').val();
    var unit_cuci = $('#unit_cuci').val();

    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptppi/previewDataCuci'),  
        data: {
            "tgl_mulai": tgl_mulai,
            "tgl_selesai": tgl_selesai,
            "tindakan_apd": tindakan_apd,
            "unit_cuci": unit_cuci      
        },
        success: function (response) {
            console.log(response);
            $('.preview-data-cuci').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        }
    });
}



function previewDataBenjam() {
    var bln_mulai = $('#bln_mulai_benjam').val();
    var bln_selesai = $('#bln_selesai_benjam').val();
    var unit_benjam = $('#unit_benjam').val();

    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').startOf('month').format('YYYY-MM-DD');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptppi/previewDataBenjam'),
        data: {
            "tgl_mulai": tgl_mulai,
            "tgl_selesai": tgl_selesai,
            "unit_benjam": unit_benjam
        },
        success: function (response) {
            console.log(response);
            $('.preview-data-benjam').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        }
    });
}



function previewDataIdo() {
    var bln_mulai = $('#bln_mulai_ido').val();
    var bln_selesai = $('#bln_selesai_ido').val();

    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').startOf('month').format('YYYY-MM-DD');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptppi/previewDataIdo'),
        data: {
            "tgl_mulai": tgl_mulai,
            "tgl_selesai": tgl_selesai,
        },
        success: function (response) {
            console.log(response);
            $('.preview-data-ido').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        }
    });
}

function previewDataCucilengkap(){ 
    var bln_mulai               = $('#bln_mulai_cucilengkap').val();
    var bln_selesai             = $('#bln_selesai_cucilengkap').val();
    var tindakan_cucilengkap    = $('#tindakan_cucilengkap').val();
    var unit_cucilengkap        = $('#unit_cucilengkap').val();


    var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
    var tgl_selesai = moment(bln_selesai, 'MM-YYYY').format('YYYY-MM-DD');
    $.ajax({
        type: "GET",
        url: base_url('rptppi/previewDataCucilengkap'), 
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

function excelIdo() {
    // Get all tables from the preview area (adjust selector as necessary)
    var tables = document.querySelectorAll(".preview-data-ido table");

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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_ido.xlsx");
}




function exportData(type){
    const fileName = 'exported-sheet.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}