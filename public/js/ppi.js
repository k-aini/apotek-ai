
$(function () {

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refresh-sejam").click(function () {
        tableSejam.ajax.reload();
        barPpiSejam();
    });
    $(".btn-refresh-ido").click(function () {
        tableMain.ajax.reload();
    });

    $("#unit_id").select2({
        placeholder: 'Masukkan Unit',
        allowClear: true,
        width: 'resolve',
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        }, 
        templateSelection: formatSelection
    }).on('select2:select', function (e) {

        var selectedUnitId = e.params.data.id;
        tableMain.ajax.reload(null, true); 
        barPpiSejam();
        // var selectedUnitId = e.params.data.id;
        // tableMain.ajax.reload({
        //     data: {
        //         unit_id: selectedUnitId
        //     }
        // });
    });

    $("#unit_id_sejam").select2({
        placeholder: 'Masukkan Unit',
        allowClear: true,
        width: 'resolve',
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        },
        templateSelection: formatSelection
    }).on('select2:select', function (e) {
        var selectedUnitId = e.params.data.id;
        tableSejam.ajax.reload(null, true);
        barPpiSejam();
    });
 

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
  

    $(".btn-submit-input-linen").click(function () {
        submit();
    });
    $('#unit_id_sejam').on('select2:select', function (e) {
        $('#unit_id_sejam2').val(e.params.data.id );
        
    });



    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [  
            {"data": "id"},   
            {"data": "unit.nama"}, 
            {"data": "jenis"}, 
            {"data": "jajal"},     
            {"data": "btn"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if ($("#unit_id").val() == '') {
                    return false;
                }
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('ppi/tableMain'),
            method: 'POST',
            data: function (d) {
                // Mengirim nilai unit_id yang dipilih sebagai parameter
                d.unit_id = $("#unit_id").val();
            }
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that
                .search(this.value)
                .draw();
            //}
        });
    });  
    
  
                tableSejam = $('#tableSejam').DataTable({
                    bProcessing: true,
                    bServerSide: true,
                    columnDefs: [{
                        "orderable": false,
                        "targets": 1
                    }],
                    lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                    columns: [  
                        {"data": "tanggal"},
                        {"data": "unit_nama"},   
                        {"data": "tindakan_nama"}, 
                        {"data": "total_nilai"}, 
                        {"data": "rata_rata"},    
                        {"data": "btn"}
                    ],
                    order: [
                        [0, "asc"],
                    ],
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function () {
                            if ($("#unit_id_sejam").val() == '') {
                                return false;
                            }
                            if (tableSejam.hasOwnProperty('settings')) {
                                tableSejam.settings()[0].jqXHR.abort();
                            }
                        },
                        url: base_url('ppi/tableSejam'),
                        method: 'POST',
                        data: function (d) {
                            // Mengirim nilai unit_id yang dipilih sebagai parameter
                            d.unit_id = $("#unit_id_sejam").val();
                            d.tgl = $("#bulan_tahun_sejam").val();
                        }
                    },
                    sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                    oLanguage: datatableLang
                });


                $('#tableSejam tfoot th').each(function () {
                    var title = $('#tableSejam tfoot th').eq($(this).index()).text();
                    if (title !== "ID") {
                        $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                    } else {
                        $(this).html('');
                    }
                });
                tableSejam.columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change', function (ev) {
                        that
                            .search(this.value)
                            .draw();
                        //}
                    });
                });  

                function barPpiSejam() {
                    var unitId = $('#unit_id_sejam').val();
                    var bulanTahun = $('#bulan_tahun_sejam').val();
                
                    $.ajax({
                        type: "GET",
                        url: base_url('ppi/barPpiSejam'),
                        data: {
                            '_token': $('meta[name="csrf-token"]').attr('content'),
                            'unit_id': unitId,
                            'bulan_tahun': bulanTahun
                        },
                        beforeSend: function() {
                            $('#lineSejam').html('');
                        },
                        success: function(data) {
                            console.log('Data received for chart:', data);  // Log data received
                
                            if (data) {
                                var seriesData = {};
                                var categories = Array.from({length: 31}, (_, i) => (i + 1).toString());
                
                                data.forEach(function(item) {
                                    if (!seriesData[item.nama]) {
                                        seriesData[item.nama] = {
                                            name: item.nama,
                                            data: new Array(31).fill(0)
                                        };
                                    }
                                    var tanggal = parseInt(item.hari);
                                    var index = tanggal - 1;
                                    seriesData[item.nama].data[index] = parseFloat(item.rata_rata);
                                });
                
                                var seriesArray = Object.values(seriesData);
                                console.log('Series Data:', seriesArray); // Log series data
                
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
                                            }
                                        }
                                    },
                                    markers: { size: 5 },
                                    legend: { show: true, position: 'top' },
                                    dataLabels: {
                                        enabled: true,
                                        formatter: function(val) { return val !== 0 ? val : ''; },
                                        background: {
                                            enabled: true,
                                            foreColor: '#000',
                                            borderColor: '#ff0000'
                                        }
                                    },
                                    xaxis: { categories: categories },
                                    series: seriesArray,
                                    grid: { show: true },
                                    yaxis: {
                                        show: true,
                                        labels: { formatter: function(val) { return val; } }
                                    },
                                    tooltip: {
                                        enabled: true,
                                        y: {
                                            formatter: function(val) { return val !== 0 ? val : ''; },
                                            title: { formatter: (seriesName) => seriesName }
                                        }
                                    },
                                    stroke: { curve: 'smooth' },
                                    title: { text: 'Grafik Hasil PPI', align: 'center' }
                                };
                
                                var lineChart = new ApexCharts(document.querySelector("#lineSejam"), options);
                                lineChart.render().then(() => {
                                    console.log('Chart rendered successfully');  // Log success rendering
                                }).catch(error => {
                                    console.error('Error rendering chart:', error);  // Log rendering error
                                });
                            }
                        },
                        error: function(event, textStatus, errorThrown) {
                            console.error("Error: ", textStatus, errorThrown);
                        }
                    });
                }
                
                // Trigger chart rendering on initial load and when filters are changed
                $('#unit_id_sejam, #bulan_tahun_sejam').change(barPpiSejam);
                
                // Initial load
                barPpiSejam();
                

});

// function barPpiSejam() {
//     var unitId = $('#unit_id_sejam').val();
//     var bulanTahun = $('#bulan_tahun').val();

//     console.log('Sending request with:', { unit_id: unitId, bulan_tahun: bulanTahun });

//     $.ajax({
//         type: "GET",
//         url: base_url('ppi/barPpiSejam'),
//         data: {
//             '_token': $('meta[name="csrf-token"]').attr('content'),
//             'unit_id': unitId,
//             'bulan_tahun': bulanTahun
//         },
//         beforeSend: function() {
//             $('#line-sejam-unit').html('');
//         },
//         success: function(data) {
//             console.log('Received response:', data);

//             if (data) {
//                 var seriesData = {};
//                 var categories = [];

//                 for (var i = 1; i <= 31; i++) {
//                     categories.push(i.toString());
//                 }

//                 data.forEach(function(item) {
//                     if (!seriesData[item.nama]) {
//                         seriesData[item.nama] = {
//                             name: item.nama,
//                             data: new Array(31).fill(null),
//                             color: chartColors[categories.indexOf(item.hari.toString()) % chartColors.length]
//                         };
//                     }
//                     var tanggal = parseInt(item.hari);
//                     var index = tanggal - 1;
//                     seriesData[item.nama].data[index] = parseFloat(item.rata_rata);
//                 });

//                 for (var key in seriesData) {
//                     seriesData[key].data = seriesData[key].data.map(value => value !== null ? value : 0);
//                 }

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
//                             return val !== 0 ? val : '';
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
//                                 return val;
//                             },
//                         },
//                     },
//                     tooltip: {
//                         enabled: true,
//                         y: {
//                             formatter: function(val, opt) {
//                                 return val !== 0 ? val : '';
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
//                         text: 'Grafik Hasil PPI',
//                         align: 'center',
//                     }
//                 };

//                 var lineChart = new ApexCharts(document.querySelector("#line-sejam-unit"), options);
//                 lineChart.render();
//             }
//         },
//         error: function(event, textStatus, errorThrown) {
//             console.error("Error: ", textStatus, errorThrown);
//         }
//     });
// }








    

 

