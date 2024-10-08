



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
        // Show the container
        $('#container').show();
        
        // Call the function to preview data
        previewDataJenis();
    
        // Get the selected indicator
        var indikator_jenis = $('#indikator_jenis').val();
        
        // Check if an indicator is selected
        if (indikator_jenis !== null && indikator_jenis !== '') {
            barIndikator();
        } else {

        }
    });

    $(".btn-preview-unit").click(function () {
        previewDataUnit();
    });
    

    $(".btn-excel").click(function () {
        excel();
    });

    $(".btn-excel-jenis").click(function () {
        excelRekap();
    });
    $(".btn-excel-rekap").click(function () {
        excelJenis();
    });
    $(".btn-excel-unit").click(function () {
        excelUnit();
    });
    

    $(".btn-print").click(function (event) {
        event.preventDefault();
        $("#form_print").submit();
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

    $("#indikator_unit").select2({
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
    $("#jenis_indikator_unit").select2({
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

    $("#unit_unit").select2({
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

function previewDataUnit(){ 
    var indikator               = $('#indikator').val();
    var unit                    = $('#unit').val();
    var jenis_indikator_unit    =$('#jenis_indikator_unit').val();
  
    $.ajax({
        type: "GET",
        url: base_url('rptMutu/previewDataUnit'), 
        data: {
            "indikator"             : indikator, 
            "unit"                  : unit ,
            "jenis_indikator_unit"  :jenis_indikator_unit
        },
        success: function (obj) {
            console.log(obj);
            $('.preview-data-unit').html(obj);
        },
        error: function (event, textStatus, errorThrown) {
            console.error('Error: ', errorThrown);
        }
    });
}



function excel() {
    // Get all tables from the preview area (adjust selector as necessary)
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
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "Laporan_mutu_Unit.xlsx");
}

function excelRekap() {
    // Get the table from the preview
    var table = document.querySelector(".preview-data-rekap table");

    if (!table) {
        alert('No data available to download.');
        return;
    }

    // Create a new workbook
    var wb = XLSX.utils.book_new();

    // Convert the HTML table to a worksheet
    var ws = XLSX.utils.table_to_sheet(table);

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, "Rekap Data");

    // Create Excel file and trigger download
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }

    // Save the Excel file using FileSaver.js
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "mutu_rekap.xlsx");
}


function excelJenis() {
    // Get the table from the preview
    var table = document.querySelector(".preview-data-rekap table");

    if (!table) {
        alert('No data available to download.');
        return;
    }

    // Create a new workbook
    var wb = XLSX.utils.book_new();

    // Convert the HTML table to a worksheet
    var ws = XLSX.utils.table_to_sheet(table);

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, "Jenis Data");

    // Create Excel file and trigger download
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }

    // Save the Excel file using FileSaver.js
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "mutu_jenis.xlsx");
}

// function barIndikator() {
//     var tgl_mulai_jenis = $('#tgl_mulai_jenis').val();
//     var tgl_selesai_jenis = $('#tgl_selesai_jenis').val();
//     var indikator_jenis = $('#indikator_jenis').val();
//     var jenis_indikator_jenis = $('#jenis_indikator_jenis').val();

//     var startDate = moment(tgl_mulai_jenis, 'MM-YYYY').startOf('month').format('YYYY-MM-DD');
//     var endDate = moment(tgl_selesai_jenis, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

//     $.ajax({
//         type: "GET",
//         url: base_url('rptMutu/barIndikator'),
//         data: {
//             '_token': $('meta[name="csrf-token"]').attr('content'),
//             "tgl_mulai_jenis": startDate,  // Send converted start date
//             "tgl_selesai_jenis": endDate,  // Send converted end date
//             "indikator_jenis": indikator_jenis,
//             "jenis_indikator_jenis": jenis_indikator_jenis
//         },
//         beforeSend: function() {
//             $('#line-penilaian').html('');
//         },
//         success: function(data) {
//             if (data) {
//                 var seriesData = [];
//                 var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

//                 var nilaiPerBulan = Array(12).fill(0);

//                 data.forEach(function(item) {
//                     var monthIndex = parseInt(item.bulan) - 1;
//                     nilaiPerBulan[monthIndex] = parseFloat(item.avg_hasil);
//                 });

//                 seriesData.push({
//                     name: 'Nilai Indikator',
//                     data: nilaiPerBulan
//                 });

//                 var options = {
//                     chart: {
//                         height: 350,
//                         type: 'line',
//                         toolbar: {
//                             show: true,
//                             tools: {
//                                 download: true,
//                                 selection: false,
//                                 zoom: true,
//                                 zoomin: true,
//                                 zoomout: true,
//                                 pan: false,
//                                 reset: false
//                             },
//                         }
//                     },
//                     markers: {
//                         size: 5,
//                     },
//                     legend: {
//                         show: true,
//                         position: 'top',
//                     },
//                     dataLabels: {
//                         enabled: true,
//                         formatter: function(val) {
//                             return val !== 0 ? val.toFixed(2) : '';
//                         },
//                         background: {
//                             enabled: true,
//                             foreColor: '#000',
//                             borderColor: '#ff0000',
//                         },
//                     },
//                     xaxis: {
//                         categories: categories
//                     },
//                     series: seriesData,
//                     grid: {
//                         show: true,
//                     },
//                     yaxis: {
//                         show: true,
//                         labels: {
//                             formatter: function(val) {
//                                 return val.toFixed(2);
//                             },
//                         },
//                     },
//                     tooltip: {
//                         enabled: true,
//                         y: {
//                             formatter: function(val) {
//                                 return val.toFixed(2);
//                             },
//                             title: {
//                                 formatter: () => 'Nilai',
//                             },
//                         },
//                     },
//                     stroke: {
//                         curve: 'smooth',
//                     },
//                     title: {
//                         text: 'Grafik Nilai Indikator Bulanan',
//                         align: 'center',
//                     }
//                 };

//                 var lineChart = new ApexCharts(document.querySelector("#line-penilaian"), options);
//                 lineChart.render();
//             }
//         },
//         error: function(event, textStatus, errorThrown) {
//             console.error("Error: ", textStatus, errorThrown);
//         }
//     });
// }

function barIndikator() {
    var tgl_mulai_jenis = $('#tgl_mulai_jenis').val();
    var tgl_selesai_jenis = $('#tgl_selesai_jenis').val();
    var indikator_jenis = $('#indikator_jenis').val();
    var jenis_indikator_jenis = $('#jenis_indikator_jenis').val();

    var startDate = moment(tgl_mulai_jenis, 'MM-YYYY').startOf('month').format('YYYY-MM-DD');
    var endDate = moment(tgl_selesai_jenis, 'MM-YYYY').endOf('month').format('YYYY-MM-DD');

    $.ajax({
        type: "GET",
        url: base_url('rptMutu/barIndikator'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            "tgl_mulai_jenis": startDate,  // Send converted start date
            "tgl_selesai_jenis": endDate,  // Send converted end date
            "indikator_jenis": indikator_jenis,
            "jenis_indikator_jenis": jenis_indikator_jenis
        },
        beforeSend: function() {
            $('#line-penilaian').html('');
            $('#nilai-summary').html(''); // Clear the previous summary if exists
        },
        success: function(data) {
            if (data) {
                var seriesData = [];
                var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                var nilaiPerBulan = Array(12).fill(0);
                var total_num = 0;
                var total_denum = 0;

                data.forEach(function(item) {
                    var monthIndex = parseInt(item.bulan) - 1;
                    nilaiPerBulan[monthIndex] = parseFloat(item.avg_hasil);
                    
                    // Sum total_num and total_denum
                    total_num += parseFloat(item.total_num || 0);
                    total_denum += parseFloat(item.total_denum || 0);
                });

                seriesData.push({
                    name: 'Nilai Indikator',
                    data: nilaiPerBulan
                });

                var options = {
                    chart: {
                        height: 350,
                        type: 'line',
                        toolbar: {
                            show: true,
                            tools: {
                                download: true,
                                selection: false,
                                zoom: true,
                                zoomin: true,
                                zoomout: true,
                                pan: false,
                                reset: false
                            },
                        }
                    },
                    markers: {
                        size: 5,
                    },
                    legend: {
                        show: true,
                        position: 'top',
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val !== 0 ? val.toFixed(2) : '';
                        },
                        background: {
                            enabled: true,
                            foreColor: '#000',
                            borderColor: '#ff0000',
                        },
                    },
                    xaxis: {
                        categories: categories
                    },
                    series: seriesData,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function(val) {
                                return val.toFixed(2);
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function(val) {
                                return val.toFixed(2);
                            },
                            title: {
                                formatter: () => 'Nilai',
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Nilai Indikator Bulanan',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#line-penilaian"), options);
                lineChart.render();

                // Display total_num and total_denum in a separate div after the chart
                $('#nilai-summary').html(`
                    <div class="alert alert-info mt-3">
                        <strong>Summary:</strong><br>
                        Total Num: ${total_num.toFixed(2)}<br>
                        Total Denum: ${total_denum.toFixed(2)}
                    </div>
                `);
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}


function excelUnit() {
    // Get the table from the preview
    var table = document.querySelector(".preview-data-unit table");

    if (!table) {
        alert('No data available to download.');
        return;
    }

    // Create a new workbook
    var wb = XLSX.utils.book_new();

    // Convert the HTML table to a worksheet
    var ws = XLSX.utils.table_to_sheet(table);

    // Add the worksheet to the workbook
    XLSX.utils.book_append_sheet(wb, ws, "Jenis Data");

    // Create Excel file and trigger download
    var wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'binary' });

    function s2ab(s) {
        var buf = new ArrayBuffer(s.length);
        var view = new Uint8Array(buf);
        for (var i = 0; i < s.length; i++) {
            view[i] = s.charCodeAt(i) & 0xFF;
        }
        return buf;
    }

    // Save the Excel file using FileSaver.js
    saveAs(new Blob([s2ab(wbout)], { type: "application/octet-stream" }), "mutu_jenis.xlsx");
}