
$(function () {


    var unitIdo = parseInt($('#unit_ido').val());
    var isReadOnly = (unitIdo !== 1 && unitIdo !== 70);

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refresh-sejam").click(function () {
        tableSejam.ajax.reload();
        barPpiSejam();
    });
    $(".btn-refresh-ido").click(function () {
        tableIdo.ajax.reload();
    });

    $("#unit_id").select2({
        placeholder: 'Masukkan Unit',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getUnitPpi'),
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
    });

    $("#unit_id_sejam").select2({
        placeholder: 'Masukkan Unit',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getUnitPpi'),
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

    $('#bulan_tahun_sejam').datepicker({
        language: 'en',
        minView: 'months',
        view: 'months',
        dateFormat: 'mm-yyyy',
        onSelect: function(formattedDate, date, inst) {
            $('#bulan_tahun_sejam').val(formattedDate);
            selectedDate = formattedDate;
            tableSejam.ajax.reload(); 
            barPpiSejam();
        }
    });
    var defaultDate = new Date();
    var formattedDefaultDate = ("0" + (defaultDate.getMonth() + 1)).slice(-2) + "-" + defaultDate.getFullYear();
    $('#bulan_tahun_sejam').val(formattedDefaultDate);

 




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
                
                

                

                tableIdo = $('#tableIdo').DataTable({
                    bProcessing: true,
                    bServerSide: true,
                    columnDefs: [{
                        "orderable": true,
                        "targets": 10  // Menyesuaikan dengan jumlah kolom yang benar
                    }],
                    lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                    columns: [  
                        {"data": "nama_pasien"}, 
                        {"data": "kd_pasien"},   
                        {"data": "nama_dokter"}, 
                        {"data": "tanggal"}, 
                        {"data": "diagnosa"},
                        {"data": "tindakan"},
                        {"data": "jam_mulai", "render": function(data, type, row) {
                            return data ? data.substring(0, 5) : '';
                        }},
                        {"data": "jam_akhir", "render": function(data, type, row) {
                            return data ? data.substring(0, 5) : '';
                        }},  
                        {
                            "data": "antibiotik",
                            "render": function(data, type, row) {
                                if (isReadOnly) {
                                    return `<input type="text" class="form-control" value="${data}" readonly>`;
                                } else {
                                    return `<textarea class="form-control edit-antibiotik" data-id="${row.id_trans}">${data}</textarea>`;
                                }
                            }
                        },
                        {
                            "data": "ido",
                            "render": function(data, type, row) {
                                if (isReadOnly) {
                                    return `<input type="text" class="form-control" value="${data === "1" ? "IDO" : "TIDAK"}" readonly>`;
                                } else {
                                    return `
                                        <select class="form-control select-ido" data-id="${row.id_trans}">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="1" ${data === "1" ? "selected" : ""}>IDO</option>
                                            <option value="0" ${data === "0" ? "selected" : ""}>TIDAK</option>
                                        </select>`;
                                }
                            }
                        },
                        {
                            "data": "KLASIFIKASILUKA",
                            "render": function(data, type, row) {
                                if (isReadOnly) {
                                    return `<input type="text" class="form-control" value="${data}" readonly>`;
                                } else {
                                    return `<textarea class="form-control edit-klasifikasiluka" data-id="${row.id_trans}">${data}</textarea>`;
                                }
                            }
                        },
                        {"data": "btn"}
                    ],
                    order: [
                        [3, "asc"],
                    ],
                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function () {
                            if (tableIdo.hasOwnProperty('settings')) {
                                tableIdo.settings()[0].jqXHR.abort();
                            }
                        },
                        url: base_url('ppi/tableIdo'),
                        method: 'POST',
                        data: function (d) {
                        }
                    },
                    sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                    oLanguage: datatableLang,
                    rowCallback: function(row, data, index) {
                        if (data.ido == 1) {
                            $(row).addClass('highlight-red');
                        }
                    }
                });
                $('#tableIdo tfoot th').each(function () {
                    var title = $(this).text();
                    if (title !== "ID") {
                        $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                    } else {
                        $(this).html('');
                    }
                });
                tableIdo.columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change', function () {
                        that.search(this.value).draw();
                    });
                });
                
                $('#tableIdo').on('change', '.select-ido', function() {
                    var id_trans = $(this).data('id');
                    var ido = $(this).val();
            
                    $.ajax({
                        url: base_url('ppi/updateIdoStatus'),
                        method: 'POST',
                        data: {
                            id_trans: id_trans,
                            ido: ido,
                            '_token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.metadata.code == 200) {
                                toastbs(response.metadata.message, 'Berhasil', 'success');
                            } else {
                                toastbs(response.metadata.message, 'Kesalahan', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            toastbs("An error occurred: " + error, 'Kesalahan', 'error');
                        }
                    });
                });
                $('#tableIdo tbody').on('change', '.edit-antibiotik', function() {
                    var id_trans = $(this).data('id');
                    var newValue = $(this).val();
                    updateAntibiotik(id_trans, newValue);
                });
                $('#tableIdo tbody').on('change', '.edit-klasifikasiluka', function() {
                    var id_trans = $(this).data('id');
                    var newValue = $(this).val();
                    updateKlasifikasiLuka(id_trans, newValue);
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
                   // console.log('Data received for chart:', data);  // Log data received
        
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
        
        $('#bulan_tahun_sejam').change(function() {
            tableSejam.ajax.reload(); 
            barPpiSejam();
        });
    
        // Initial load
        barPpiSejam();
        

        function updateAntibiotik(id_trans, newValue) {
            $.ajax({
                url: base_url('ppi/updateAntibiotik'),
                method: 'POST', 
                data: {
                    id_trans: id_trans,
                    antibiotik: newValue,
                    '_token': $('meta[name="csrf-token"]').attr('content') 
                },
                success: function(response) {
                    if (response.success) {
                        alert('Antibiotik berhasil diupdate');
                    } else {
                        alert('Gagal mengupdate antibiotik');
                    }
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan');
                }
            });
        }

        function updateKlasifikasiLuka(id_trans, newValue) {
            $.ajax({
                url: base_url('ppi/updateKlasifikasiLuka'),
                method: 'POST',
                data: {
                    id_trans: id_trans,
                    klasifikasiluka: newValue,
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.metadata.code == 200) {
                        toastbs(response.metadata.message, 'Berhasil', 'success');
                    } else {
                        toastbs(response.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    toastbs("An error occurred: " + error, 'Kesalahan', 'error');
                }
            });
        }
        
        
});


function deleteData(id, unit_id) {
    swal({
        title: "Konfirmasi Hapus",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('ppi/deleteData'),
                data: {
                    id: id,
                    unit_id: unit_id,
                    stat: "delete",
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                    } else {
                        toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    pharseError(event, errorThrown);
                }
            });
        }
    });
}












    

 

