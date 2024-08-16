
var chartColors = ['#008FFB', '#00E396'];
var chartColorsApd = ['#FEB019', '#FF4560', '#775DD0','#008FFB', '#00E396'];
var chartColorsTangan = ['#EE5DFC', '#06FEF7', '#06FE60','#1DFE06', '#D8FE06','#FE8D06','#FB3232'];

var chartBarIndikator;

$(function () {

    $(".btn-submit").click(function () {
        submit();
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
            barIndikator(); 
        }
    });
    var defaultDate = new Date();
    var formattedDefaultDate = ("0" + (defaultDate.getMonth() + 1)).slice(-2) + "-" + defaultDate.getFullYear();
    $('#bulan_tahun').val(formattedDefaultDate);

    initializeTableDetail();
   barIndikator();

   

    
   
});


function submit() {
    $("#form_indikator").ajaxForm({
        type: "POST",
        url: $("#form_indikator").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                tableDetail.ajax.reload();
                $("#num").val('');
                $("#denum").val('');
                $("#keterangan").val('');
                tableDetail.destroy();
                initializeTableDetail();
                barIndikator();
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




function barIndikator() {
    var indikator_id = $('#id').val();
    var bulanTahun = $('#bulan_tahun').val();

   // console.log('Sending request with:', { indikator_id: indikator_id, bulan_tahun: bulanTahun });

    $.ajax({
        type: "GET",
        url: base_url('indikator/barIndikator'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'id': indikator_id,  
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#line-penilaian-unit').html('');
        },
        success: function(data) {
            //console.log('Received response:', data);

            if (data) {
                var seriesData = {};
                var categories = [];

                for (var i = 1; i <= 31; i++) {
                    categories.push(i.toString());
                }

                data.forEach(function(item) {
                    if (!seriesData[item.indikator_id]) {
                        seriesData[item.indikator_id] = {
                            name: item.indikator_id,
                            data: new Array(31).fill(0),
                            color: chartColors[Object.keys(seriesData).length % chartColors.length]
                        };
                    }
                    var tanggal = parseInt(item.hari);
                    var index = tanggal - 1;
                    seriesData[item.indikator_id].data[index] += parseFloat(item.nilai);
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
                        text: 'Grafik Hasil Indikator',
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
            {"data": "tgl_tran"},
            {"data": "indikator.nama"},
            {"data": "num"},
            {"data": "denum"},
            {"data": "hasil"},
            {"data": "btn"}
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: base_url('indikator/tableDetail'),
            data: function(d) {
                d.id = $("#id").val();
                // d.unit = $("#unit_id").val();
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
        barIndikator();
    });

    $('#tableDetail tbody').on('click', 'button.btn-edit-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        $("#idedit").val(data.id);
        $("#keterangan").val(data.keterangan);
        $("#num").val(data.num);
        $("#denum").val(data.denum);
        var dateParts = data.tgl_tran.split('-');
        var formattedDate = dateParts[2] + '-' + dateParts[1] + '-' + dateParts[0];
        $("#tgl_tran").val(formattedDate);

    });

    $('#tableDetail tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableDetail.row($(this).parents('tr')).data();
        deleteDetail(data.id);
    });
}

function deleteDetail(id) {
    swal({
        title: "Konfirmasi Hapus Indikator",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('indikator/deleteDetail'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        tableDetail.ajax.reload();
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













    

 

