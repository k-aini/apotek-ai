var chartColors = ['#0099FF'];
var chartBarPpiCuci;
// var chartBarPpiApd;


$(function () {
    barPpiCuci();
    $("#tindakan_id").select2({
        placeholder: 'Masukkan Nama Tindakan',
        allowClear: true,
        width: 'resolve',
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        }, 
        templateSelection: formatSelection
    });

    if (tindakan_id) {
        getTindakan(tindakan_id);
    }

    if (jenis_id) {
        getJenis(jenis_id)
    }
    
    cekJenis();

    $("#jenis_id").select2({
        placeholder: 'Masukkan Nama Tindakan',
        allowClear: true,
        width: 'resolve',
        ajax: {
            url: base_url('reference/getPpiJenis'),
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

    $("#jenis_id").on('change', function(){
        var selectedJenisId = $(this).val();
        var selectedTindakanId = $("#tindakan_id").val(); // Get value from #jenis_id
    
        $.ajax({
                url: base_url('reference/getPpiTindakanSub'), 
                type: 'GET',
                dataType: 'json',
                data: {
                    id: selectedTindakanId,
                    jenis_id: selectedJenisId 
                },
                success: function(response){
                    $('#tindakan_sub_table_body').empty();
                    $.each(response.results, function(index, item){
                        var options = '';
                        options += '<option value="100">Ya</option>';
                        options += '<option value="0">Tidak</option>';
                        
                        var newRow = '<tr>' +
                            '<td>' + item.jenis_id + '</td>' + 
                            '<td>' + item.jenis_id_sub + '</td>' + 
                            '<td>' + item.jenis_nama + '</td>' +
                            '<td>' + item.tindakan_nama_sub + '</td>' +
                            '<td>' +
                                '<select class="form-select">' +
                                    options +
                                '</select>' +
                            '</td>' +
                            '</tr>';
                        $('#tindakan_sub_table_body').append(newRow);
                    });                  
                }
            });
        
       

        

    });
    
    

    $("#petugas").select2({
        placeholder: 'Masukkan Nama Petugas',
        allowClear: true,
        width: 'resolve',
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
        $('#jabatan_id').val(e.params.data.jenis_pegawai_id );
        
    });
    $('#tindakan_id').on('select2:select', function (e) {
        $('#nama').val(e.params.data.nama );
        
    });

    
    

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
  

    $(".btn-submit-input-linen").click(function () {
        submit();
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
            {"data": "jenis.jenis_nama"},   
            {"data": "nama"}, 
            {"data": "ukuran"},
            {"data": "qty"},     
            {"data": "stock.stock"},
            {"data": "stock.stock_blmValidasi"},       
            {"data": "satuan"},                    
            {"data": "status"},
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
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('ppi/tableMain'),
            method: 'POST'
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
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });


    $('#tableMain tbody').on('click', 'button.btn-edit', function () {

        $('html, body').animate({
            scrollTop: 0
        }, 500);

        var data = tableMain.row($(this).parents('tr')).data();
        console.log(data);
        $("#id").val(data.no_trans);
        $("#qty").val(data.qty);
        $("#qtylama").val(data.qty);
        $("#ukuran").val(data.ukuran);
        $("#nama").val(data.nama);
        $("#jenis_id").val(data.jenis_id);
        $("#jenis_sub_id1").val(data.jenis_sub_id);
        getLinenJenis(data.jenis_sub_id);
        getSupplier(data.supplier_id);
        $("#tgl_beli").val(data.tgl_beli);
        $("#total_harga").val(data.total_harga);
        $("#harga").val(data.harga);
        $("#keterangan").val(data.keterangan);
    });



   
              

});



function cekJenis() {
    
    if (tindakan_id) {
        getTindakan(tindakan_id);
    } else {
        getTindakan(1);
    }

    if (jenis_id) {
        getJenis(jenis_id)
    } else {
        getJenis(201)
    }

    $('.tindakan').show('fast');

    }



function getTindakan(id) {
    if (id) {
        var tindakan_id = $('#tindakan_id');
        $.ajax({
            url: base_url('reference/getPpiTindakan'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                tindakan_id.append(option).trigger('change');
            });
            tindakan_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getJenis(id) {
    if (id) {
        var jenis_id = $('#jenis_id');
        $.ajax({
            url: base_url('reference/getPpiTindakanKepatuhan'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {

            // create the option and append to Select2
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                jenis_id.append(option).trigger('change');
            });

            // manually trigger the `select2:select` event
            jenis_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}






function submit() {
    getMoney();
    
    // Serialize form data
    var formData = $("#form_add").serializeArray();
    
    // Extract 'items' data from table rows
    var itemsData = [];
    $('#tindakan_sub_table_body tr').each(function() {
        var jenisId = $(this).find('td:eq(0)').text(); // Get jenis_id from the first column
        var jenisSubId = $(this).find('td:eq(1)').text(); // Get jenis_sub_id from the second column
        var selectedOption = $(this).find('td:eq(4)').find('select').val(); // Get the selected option value from the fifth column select input
        
        // Determine the value of total_jumlah based on the selected option
        var totalJumlah = (selectedOption == '100') ? 100 : 0;
        
        itemsData.push({ jenis_id: jenisId, jenis_sub_id: jenisSubId, total_jumlah: totalJumlah });
    });
    
    // Append 'items' data to formData
    formData.push({ name: 'items', value: JSON.stringify(itemsData) });
    
    // Send AJAX request using ajaxForm()
    $("#form_add").ajaxForm({
        type: "POST",
        url: $("#form_add").attr('action'),
        data: formData,
        beforeSend: function(result) {
            disabled();
        },
        success: function(obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                $("#bar-penilaian-unit").html(obj.response);
                $("#id").val('');
                $("#keterangan").val('');
                $("#satuan").val('');
                $("#qty").val('');
                $("#qtylama").val('');
                $("#total_harga").val('');
                $("#harga").val('');
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function(event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}


function barPpiCuci() {
    $.ajax({
        type: "GET",
        url: base_url('ppi/barPpiCuci'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function(){
            $('.body-Pengeluaran').html('');
        },
        success: function (obj) {
            if (obj) {
                var dtLabel = [];
                var dtPerolehan = [];
                var dtJumlah = [];
                var bdPengeluaran = '';
                var tNilai = 0;
                var tBarang = 0;
                Object.keys(obj).forEach(function (date) {
                    dtLabel.push(date);
                    dtPerolehan.push(obj[date].nilai);
                    dtJumlah.push(obj[date].jumlah);
                    tNilai += Number(obj[date].nilai);
                    tBarang += Number(obj[date].jumlah);
                });
        
                // Generate table rows
                Object.keys(obj).forEach(function (date) {
                    bdPengeluaran += '<tr>' + 
                        '<td>'+date+'</td>' +
                        '<td class="text-end">'+numeral(obj[date].jumlah).format('0,0')+'</td>' +
                        '<td class="text-end">Rp. '+ numeral(obj[date].nilai).format('0,0') +'</td>' +
                    '</tr>';
                });
        
                // Add total row to table
                bdPengeluaran += '<tr>' + 
                    '<th class="fw-bold">Total</th>' +
                    '<th class="text-end">'+numeral(tBarang).format('0,0')+'</th>' +
                    '<th class="text-end">Rp. '+ numeral(tNilai).format('0,0') +'</th>' +
                '</tr>';
                $('.body-Pengeluaran').html(bdPengeluaran);
                var opt = {
                    chart: {
                        height: 350,
                        type: 'bar',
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
                        formatter: function (val, opt) {
                            return val;
                        },background: {
                            enabled: true,
                            foreColor: '#000',
                            borderColor: '#ff0000',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Jumlah Dana Terkumpul",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColors,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function (val, opt) {
                                return val;
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function (val, opt) {
                                return val;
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
                        text: 'Chat hasil PPI',
                        align: 'center',
                    }
                }

               
                
                if (chartBarPpiCuci !== undefined) {
                    chartBarPpiCuci.destroy();
                }
                chartBarPpiCuci = new ApexCharts(document.querySelector("#bar-penilaian-unit"), opt);
                chartBarPpiCuci.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}







    

 

