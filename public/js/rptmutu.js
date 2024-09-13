$(function () {
    $(".btn-refresh").click(function () {  
        previewData();
        previewDataRekap();
        previewDataJenis();

    });
    $(".btn-preview").click(function () {
        previewData();
    });
    $(".btn-preview-rekap").click(function () {
        previewDataRekap();
    });
    $(".btn-preview-jenis").click(function () {
        previewDataJenis();
    });


    $(".btn-print").click(function (event) {
        event.preventDefault();
        $("#form_print").submit();
    });
    
    
    
    
    $(".btn-print-cuci").click(function () {
        var bln_mulai = $('#bln_mulai_cuci').val();
        var bln_selesai = $('#bln_selesai_cuci').val();
        var tindakan_cuci = $('#tindakan_cuci').val();
        var unit_cuci = $('#unit_cuci').val();
    
        var tgl_mulai = moment(bln_mulai, 'MM-YYYY').format('YYYY-MM-01');
        var tgl_selesai = moment(bln_selesai, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');
    
        var form = $('#form_print');
        form.attr('action', base_url('rptMutu/printDataCuci'));
    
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
        form.attr('action', base_url('rptMutu/printDataBenjam'));
    
        // Clear any previously appended hidden inputs
        form.find('input[type="hidden"]').remove();
    
        form.append('<input type="hidden" name="tgl_mulai" value="' + tgl_mulai + '">');
        form.append('<input type="hidden" name="tgl_selesai" value="' + tgl_selesai + '">');
       
        if (unit_benjam) {
            form.append('<input type="hidden" name="unit_benjam" value="' + unit_benjam + '">');
        }
    
        form.submit();
    });

    //unit
        $('#bulan_mulai').on("selectDate", function (e) {
        });
    //jenis
        $('#bulan_mulai_jenis').on("selectDate", function (e) {
        });
        $('#bulan_selesai_jenis').on("selectDate", function (e) {
        });
    //rekap
        $('#bulan_mulai_rekap').on("selectDate", function (e) {
        });
        $('#bulan_selesai_rekap').on("selectDate", function (e) {
        });



    
    $("#indikator").select2({
        placeholder: 'Pilih Indikator',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getIndikator'),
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

    $("#indikator_rekap").select2({
        placeholder: 'Pilih Indikator',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getIndikator'),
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
    $("#indikator_jenis").select2({
        placeholder: 'Pilih Indikator',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getIndikator'),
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

    $("#jenis_indikator").select2({
        placeholder: 'Pilih Tindakan',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getIndikatorJenis'),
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
    $("#jenis_indikator_jenis").select2({
        placeholder: 'Pilih Tindakan',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getIndikatorJenis'),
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

    $("#unit").select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getMutuUnit'),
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

    $("#unit_rekap").select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getMutuUnit'),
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
    var indikator       = $('#indikator').val();
    var unit            = $('#unit').val();
  
    $.ajax({
        type: "GET",
        url: base_url('rptMutu/previewData'), 
        data: {
            "tgl_mulai"     : tgl_mulai,
            "indikator"     : indikator, 
            "unit"          : unit 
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

function previewDataRekap() { 
    var tgl_mulai_rekap         = $('#tgl_mulai_rekap').val();
    var tgl_selesai_rekap       = $('#tgl_selesai_rekap').val();
    var unit_rekap              = $('#unit_rekap').val();
    var indikator_rekap         = $('#indikator_rekap').val();
    var jenis_indikator         = $('#jenis_indikator').val();

    $.ajax({
        type: "GET",
        url: base_url('rptMutu/previewDataRekap'),  
        data: {
            "tgl_mulai_rekap"       : tgl_mulai_rekap,
            "tgl_selesai_rekap"     : tgl_selesai_rekap,
            "unit_rekap"            : unit_rekap,
            "indikator_rekap"       : indikator_rekap,
            "jenis_indikator"       :jenis_indikator
                  
        },
        success: function (response) {
            console.log(response);
            $('.preview-data-rekap').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        }
    });
}



function previewDataJenis() {
    var tgl_mulai_jenis         = $('#tgl_mulai_jenis').val();
    var tgl_selesai_jenis       = $('#tgl_selesai_jenis').val();
    var indikator_jenis         = $('#indikator_jenis').val();
    var jenis_indikator_jenis   =$('#jenis_indikator_jenis').val();
    console.log(tgl_mulai_jenis);

    $.ajax({
        type: "GET",
        url: base_url('rptMutu/previewDataJenis'),
        data: {
            "tgl_mulai_jenis"       : tgl_mulai_jenis,
            "tgl_selesai_jenis"     : tgl_selesai_jenis,
            "indikator_jenis"       : indikator_jenis,
            "jenis_indikator_jenis" :jenis_indikator_jenis
        },
        success: function (response) {
            console.log(response);
            $('.preview-data-jenis').html(response);
        },
        error: function (event, textStatus, errorThrown) {
            console.log('Error:', errorThrown);
        }
    });
}


function exportData(type){
    const fileName = 'exported-sheet.' + type
    const table = document.getElementById("preview-data")
    const wb = XLSX.utils.table_to_book(table)
    XLSX.writeFile(wb, fileName)
}