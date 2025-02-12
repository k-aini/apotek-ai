$(function () {
    $(".btn-refresh").click(function () {  
        previewDataKeKsh();
        previewDataDariKsh();
        previewDataTindakan();
        previewDataPasien();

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


    // $(".btn-print-apd").click(function () {}); 
    $(".btn-print-keksh").click(function () {
        var bulan_mulai_keksh = $('#bulan_mulai_keksh').val() || '';
        var bulan_selesai_keksh = $('#bulan_selesai_keksh').val() || '';
    
        // Konversi format tanggal
        var tgl_mulai = bln_mulai ? moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01') : '';
        var tgl_selesai = bln_selesai ? moment(bln_selesai, 'MM-YYYY').format('YYYY-MM-DD') : '';
    
        // Buat URL dengan parameter yang sesuai
        var url = `${base_url('rptppi/printDataApd')}?tgl_mulai=${tgl_mulai}&tgl_selesai=${tgl_selesai}&tindakan_apd=${tindakan_apd}&unit_apd=${unit_apd}`;
        
        window.open(url, '_blank');
    });
    
    
    
    $(".btn-print-dariksh").click(function () {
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

    $(".btn-print-tindakan").click(function () {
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

    

    $(".btn-print-pasien").click(function () {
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

    
    //apd
        $('#bulan_mulai_keksh').on("selectDate", function (e) {
        });
        $('#bulan_selesai_keksh').on("selectDate", function (e) {
        });
    //cuci
        $('#bulan_mulai_dariksh').on("selectDate", function (e) {
        });
        $('#bulan_selesai_dariksh').on("selectDate", function (e) {
        });
    //benjam
        $('#bulan_mulai_tindakan').on("selectDate", function (e) {
        });
        $('#bulan_selesai_tindakan').on("selectDate", function (e) {
        });
    


    
    $("#tindakan").select2({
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
    $(".btn-excel-keksh").click(function () {
        excelKeKsh();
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



function previewDataTindakan() {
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





function previewDataPasien(){ 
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




function exportData(type){
    const fileName = 'exported-sheet.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}