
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
            barIndikator(); 
        }
    });
    
   barIndikator();

   barIndikatorBulanan();
  
   
});






function barIndikator() {
    var indikator_id            = $('#id').val();
    var bulanTahun              = $('#bulan_tahun').val();
    var id_ind                  = $('#id_ind').val();

   //console.log('Sending request with:', { indikator_id: indikator_id, bulan_tahun: bulanTahun ,id_ind:id_ind});

    $.ajax({
        type: "GET",
        url: base_url('indikator/barIndikator'),
        data: {
            '_token'            : $('meta[name="csrf-token"]').attr('content'),
            'id'                : indikator_id,  
            'bulan_tahun'       : bulanTahun,
            'id_ind'            : id_ind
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







function barIndikatorBulanan() {
    var indikator_id = $('#id').val();
    var bulanTahun = $('#bulan_tahun').val();
    var id_ind                  = $('#id_ind').val();

    $.ajax({
        type: "GET",
        url: base_url('indikator/barIndikatorBulanan'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'id'                : indikator_id,  
            'bulan_tahun'       : bulanTahun,
            'id_ind'            : id_ind
        },
        beforeSend: function() {
            $('#line-penilaian-unit-bulanan').html('');
        },
        success: function(data) {
            if (data) {
                var seriesData = [];
                var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                var nilaiPerBulan = Array(12).fill(0);

                data.forEach(function(item) {
                    var monthIndex = parseInt(item.bulan) - 1;
                    nilaiPerBulan[monthIndex] = parseFloat(item.nilai);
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

                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-unit-bulanan"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}


function submit() {
    $("#form_validasi").ajaxForm({
        type: "POST",
        url: $("#form_validasi").attr('action'),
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
                $('#form_validasi').modal("hide");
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
















    

 

