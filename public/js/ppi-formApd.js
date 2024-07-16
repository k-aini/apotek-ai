
var chartColors = ['#008FFB', '#00E396'];
var chartColorsApd = ['#FEB019', '#FF4560', '#775DD0','#008FFB', '#00E396'];
var chartColorsTangan = ['#EE5DFC', '#06FEF7', '#06FE60','#1DFE06', '#D8FE06','#FE8D06','#FB3232'];

var chartBarPpiCuci;
var chartBarPpiApd;
var chartBarPpiTangan;

$(function () {
    //barPpiCuci();

    $(".btn-submit").click(function () {
        submit();
    });

    $("#petugas").select2({
        placeholder: 'Masukkan Nama Tindakan',
        allowClear: true,
        width: 'resolve',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getPpiPetugas'),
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

    $('#petugas').on('select2:select', function (e) {
        $('#jabatan').val(e.params.data.jenis_pegawai );
        $('#jabatan_id').val(e.params.data.jenis_pegawai_id  );
    });

    $('#bulan_tahun').datepicker({
        language: 'en',
        minView: 'months',
        view: 'months',
        dateFormat: 'mm-yyyy',
        onSelect: function(formattedDate, date, inst) {
            $('#bulan_tahun').val(formattedDate);
            selectedDate = formattedDate;
            tableDetail.ajax.reload(); 
            barPpiCuci();
            barPpiApd();  
        }
    });
    var defaultDate = new Date();
    var formattedDefaultDate = ("0" + (defaultDate.getMonth() + 1)).slice(-2) + "-" + defaultDate.getFullYear();
    $('#bulan_tahun').val(formattedDefaultDate);

    initializeTableDetail();
    barPpiCuci();
    barPpiApd();
    barPpiTangan();
    

    
   
});

function submit() {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    var tableData = [];
    $('#table_id tbody tr').each(function(row, tr){
        var rowData = {
            'jenis_id': $(tr).find('td:eq(4)').text(), 
            'jenis_sub_id': $(tr).find('td:eq(5)').text(), 
            'total_jumlah': $(tr).find('td:eq(3) select').val() 
        };
        tableData.push(rowData);
    });

    var jsonData = JSON.stringify(tableData);

    var formData = {
        '_token': csrfToken,
        'tindakan_id': $('#tindakan_id').val(), 
        'unit_id': $('#unit_id').val(), 
        'nama': $('#nama').val(), 
        'petugas': $('#petugas').val(),
        'jabatan': $('#jabatan').val(), 
        'jabatan_id': $('#jabatan_id').val(), 
        'tgl': $('#tgl').val(),       
        'waktu': $('#waktu').val(), 
        'keterangan': $('#keterangan').val(), 
        'items': jsonData 
    };

    $.ajax({
        type: "POST",
        url: $("#form_add_apd").attr('action'),
        data: formData,
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableDetail.ajax.reload();
                $("#petugas").val('');
                $("#jabatan").val('');
                $("#jabatan_id").val('');
                tableDetail.destroy();
                initializeTableDetail();
                barPpiCuci();
                barPpiApd();
                barPpiTangan();
                $("#line-penilaian-unit").html(obj.response);
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}




function barPpiCuci() {
    var unitId = $('#unit_id').val();
    var bulanTahun = $('#bulan_tahun').val();

    console.log('Sending request with:', { unit_id: unitId, bulan_tahun: bulanTahun });

    $.ajax({
        type: "GET",
        url: base_url('ppi/barPpiCuci'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'unit_id': unitId,
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#line-penilaian-unit').html('');
        },
        success: function(data) {
           // console.log('Received response:', data);
        
            if (data) {
                var seriesData = {};
                var categories = [];
        
                for (var i = 1; i <= 31; i++) {
                    categories.push(i.toString());
                }
        
                data.forEach(function(item) {
                    if (!seriesData[item.tindakan_nama]) {
                        seriesData[item.tindakan_nama] = {
                            name: item.tindakan_nama,
                            data: new Array(31).fill(0), // Menggunakan fill(0) untuk inisialisasi dengan nilai 0
                            color: chartColors[Object.keys(seriesData).length % chartColors.length] // Warna berdasarkan urutan series
                        };
                    }
                    var tanggal = parseInt(item.hari);
                    var index = tanggal - 1;
                    seriesData[item.tindakan_nama].data[index] += parseFloat(item.rata_rata); // Mengakumulasi nilai rata-rata
                });
        
                var seriesArray = Object.values(seriesData);
        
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
                        formatter: function(val, opt) {
                            return val !== 0 ? val.toFixed(2) : ''; // Menggunakan toFixed(2) untuk membatasi desimal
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
                    series: seriesArray,
                    colors: chartColors,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                            title: {
                                formatter: (seriesName) => seriesName,
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Hasil PPI',
                        align: 'center',
                    }
                };
        
                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-unit"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}


function barPpiApd() {
    var unitId = $('#unit_id').val();
    var bulanTahun = $('#bulan_tahun').val();

    console.log('Sending request with:', { unit_id: unitId, bulan_tahun: bulanTahun });

    $.ajax({
        type: "GET",
        url: base_url('ppi/barPpiApd'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'unit_id': unitId,
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#line-penilaian-apd').html('');
        },
        success: function(data) {
            if (data) {
                var seriesData = {};
                var categories = [];

                for (var i = 1; i <= 31; i++) {
                    categories.push(i.toString());
                }

                data.forEach(function(item) {
                    if (!seriesData[item.penanggung_jawab_nama]) {
                        seriesData[item.penanggung_jawab_nama] = {
                            name: item.penanggung_jawab_nama,
                            data: [],
                            color: chartColorsApd[Object.keys(seriesData).length % chartColorsApd.length]
                        };
                    }
                    var tanggal = parseInt(item.hari);
                    var index = tanggal - 1;
                    while (seriesData[item.penanggung_jawab_nama].data.length < index) {
                        seriesData[item.penanggung_jawab_nama].data.push(null); // Fill with null for missing dates
                    }
                    seriesData[item.penanggung_jawab_nama].data.push(parseFloat(item.rata_rata));
                });

                var seriesArray = Object.values(seriesData);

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
                        formatter: function(val, opt) {
                            return val !== null ? val.toFixed(2) : ''; 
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
                    series: seriesArray,
                    colors: chartColorsApd,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                            title: {
                                formatter: (seriesName) => seriesName,
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Hasil PPI APD',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-apd"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}

// function barPpiApd() {
//     var unitId = $('#unit_id').val();
//     var bulanTahun = $('#bulan_tahun').val();

//     console.log('Sending request with:', { unit_id: unitId, bulan_tahun: bulanTahun });

//     $.ajax({
//         type: "GET",
//         url: base_url('ppi/barPpiApd'),
//         data: {
//             '_token': $('meta[name="csrf-token"]').attr('content'),
//             'unit_id': unitId,
//             'bulan_tahun': bulanTahun
//         },
//         beforeSend: function() {
//             $('#line-penilaian-apd').html('');
//         },
//         success: function(data) {
//             if (data) {
//                 var seriesData = {};
//                 var categories = [];

//                 for (var i = 1; i <= 31; i++) {
//                     categories.push(i.toString());
//                 }

//                 data.forEach(function(item) {
//                     if (!seriesData[item.penanggung_jawab_nama]) {
//                         seriesData[item.penanggung_jawab_nama] = {
//                             name: item.penanggung_jawab_nama,
//                             data: new Array(31).fill(null), // Initialize with null for all 31 days
//                             color: chartColors[Object.keys(seriesData).length % chartColors.length]
//                         };
//                     }
//                     var tanggal = parseInt(item.hari);
//                     var index = tanggal - 1;
//                     seriesData[item.penanggung_jawab_nama].data[index] = parseFloat(item.rata_rata);
//                 });

//                 var seriesArray = Object.values(seriesData);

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
//                         formatter: function(val, opt) {
//                             return val !== null && val !== undefined ? val.toFixed(2) : ''; // Limit to 2 decimal places and hide nulls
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
//                     series: seriesArray,
//                     colors: chartColors,
//                     grid: {
//                         show: true,
//                     },
//                     yaxis: {
//                         show: true,
//                         labels: {
//                             formatter: function(val, opt) {
//                                 return val !== null && val !== undefined ? val.toFixed(2) : ''; 
//                             },
//                         },
//                     },
//                     tooltip: {
//                         enabled: true,
//                         y: {
//                             formatter: function(val, opt) {
//                                 return val !== null && val !== undefined ? val.toFixed(2) : ''; 
//                             },
//                             title: {
//                                 formatter: (seriesName) => seriesName,
//                             },
//                         },
//                     },
//                     stroke: {
//                         curve: 'smooth',
//                     },
//                     title: {
//                         text: 'Grafik Hasil PPI APD',
//                         align: 'center',
//                     }
//                 };

//                 var lineChart = new ApexCharts(document.querySelector("#line-penilaian-apd"), options);
//                 lineChart.render();
//             }
//         },
//         error: function(event, textStatus, errorThrown) {
//             console.error("Error: ", textStatus, errorThrown);
//         }
//     });
// }



function barPpiTangan() {
    var unitId = $('#unit_id').val();
    var bulanTahun = $('#bulan_tahun').val();

    console.log('Sending request with:', { unit_id: unitId, bulan_tahun: bulanTahun });

    $.ajax({
        type: "GET",
        url: base_url('ppi/barPpiTangan'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'unit_id': unitId,
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#line-penilaian-tangan').html('');
        },
        success: function(data) {
            if (data) {
                var seriesData = {};
                var categories = [];

                for (var i = 1; i <= 31; i++) {
                    categories.push(i.toString());
                }

                data.forEach(function(item) {
                    if (!seriesData[item.penanggung_jawab_nama]) {
                        seriesData[item.penanggung_jawab_nama] = {
                            name: item.penanggung_jawab_nama,
                            data: [],
                            color: chartColorsTangan[Object.keys(seriesData).length % chartColorsTangan.length]
                        };
                    }
                    var tanggal = parseInt(item.hari);
                    var index = tanggal - 1;
                    while (seriesData[item.penanggung_jawab_nama].data.length < index) {
                        seriesData[item.penanggung_jawab_nama].data.push(null); // Fill with null for missing dates
                    }
                    seriesData[item.penanggung_jawab_nama].data.push(parseFloat(item.rata_rata));
                });

                var seriesArray = Object.values(seriesData);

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
                        formatter: function(val, opt) {
                            return val !== null ? val.toFixed(2) : ''; 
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
                    series: seriesArray,
                    colors: chartColorsTangan,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function(val, opt) {
                                return val.toFixed(2); 
                            },
                            title: {
                                formatter: (seriesName) => seriesName,
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Hasil PPI Cuci Tangan',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-tangan"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}



function initializeTableDetail() {
    tableDetail = $('#tableDetail').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 2
        }],
        lengthMenu: [[7, 25, 50, 100, 250], [7, 25, 50, 100, 250]],
        columns: [
            {"data": "tanggal"},
            {"data": "penanggung_jawab_nama"},
            {"data": "tindakan_nama"},
            {"data": "nilai"},
            {"data": "btn"}
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: base_url('ppi/tableDetail'),
            data: function(d) {
                d.id = $("#tindakan_id").val();
                d.unit = $("#unit_id").val();
                d.tgl = $("#bulan_tahun").val();
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>>",
        oLanguage: datatableLang
    });
    $('#tableDetail tfoot th').each(function () {
        var title = $('#tableDetail tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetail.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that
                .search(this.value)
                .draw();
        });
    });

    $('#bulan_tahun').change(function() {
        tableDetail.ajax.reload(); 
        barPpiCuci();// Reload DataTables when date is changed
    });
}













    

 

