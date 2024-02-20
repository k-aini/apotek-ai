var chartColors = ['#0099FF'];
var chartColorsL = ['#00FFFF'];


var chartBarPengeluaran;
var chartBarPengeluaranLogistik;
var chartBarTrouble;

$(document).ready(function () {
    barPengeluaran();
    
    barPengeluaranLogistik();

    barTrouble();
});

function barPengeluaran() {
    $.ajax({
        type: "GET",
        url: base_url('home/barPengeluaran'),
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
                obj.forEach(function (currentValue, index, arr) {
                    tNilai+=Number(currentValue.nilai);
                    tBarang+=Number(currentValue.jumlah);
                    dtLabel.push(currentValue.label);
                    dtPerolehan.push(currentValue.nilai);
                    dtJumlah.push(currentValue.jumlah);
                    bdPengeluaran+='<tr>' + 
                                    '<td>'+currentValue.label+'</td>' +
                                    '<td class="text-end">'+numeral(currentValue.jumlah).format('0,0')+'</td>' +
                                    '<td class="text-end">Rp. '+ numeral(currentValue.nilai).format('0,0') +'</td>' +
                                '</tr>'
                });
                bdPengeluaran+='<tr>' + 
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
                    // plotOptions: {
                    //     series: {
                    //         events: {
                    //         click: function (e) {
                    //             console.log("Click event triggered");
                    //             var bulan = e.point.dtLabel;
                    //             console.log("Bulan:", bulan);
                    //             //getDetailPengeluaranAset(tanggal, bulan); 
                    //         }
                    //     },
                    //         borderWidth: 0,
                    //         dataLabels: {
                    //             enabled: true,
                    //         }
                    //     }
                    // },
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
                            return 'Rp ' + numeral(val).format('0.0 a');
                        },background: {
                            enabled: true,
                            foreColor: '#000',
                            borderColor: '#ff0000',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Total Pengeluaran per bulan",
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
                                return 'Rp ' + numeral(val).format('0.0a');
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function (val, opt) {
                                return 'Rp ' + numeral(val).format('0,0.00');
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
                        text: 'Chart Pengeluaran Aset',
                        align: 'center',
                    }
                }
                if (chartBarPengeluaran !== undefined) {
                    chartBarPengeluaran.destroy();
                }
                chartBarPengeluaran = new ApexCharts(document.querySelector("#barPengeluaran"), opt);
                chartBarPengeluaran.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}
function barPengeluaranLogistik() {
    $.ajax({
        type: "GET",
        url: base_url('home/barPengeluaranLogistik'),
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
                obj.forEach(function (currentValue, index, arr) {
                    tNilai+=Number(currentValue.nilai);
                    tBarang+=Number(currentValue.jumlah);
                    dtLabel.push(currentValue.label);
                    dtPerolehan.push(currentValue.nilai);
                    dtJumlah.push(currentValue.jumlah);
                    bdPengeluaran+='<tr>' + 
                                    '<td>'+currentValue.label+'</td>' +
                                    '<td class="text-end">'+numeral(currentValue.jumlah).format('0,0')+'</td>' +
                                    '<td class="text-end">Rp. '+ numeral(currentValue.nilai).format('0,0') +'</td>' +
                                '</tr>'
                });
                bdPengeluaran+='<tr>' + 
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
                            return 'Rp ' + numeral(val).format('0.0 a');
                        },background: {
                            enabled: true,
                            foreColor: '#000',
                            borderColor: '#ff0000',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Total Pengeluaran Logistik per bulan",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsL,
                    grid: {
                        show: true,
                    },
                    yaxis: {
                        show: true,
                        labels: {
                            formatter: function (val, opt) {
                                return 'Rp ' + numeral(val).format('0.0a');
                            },
                        },
                    },
                    tooltip: {
                        enabled: true,
                        y: {
                            formatter: function (val, opt) {
                                return 'Rp ' + numeral(val).format('0,0.00');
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
                        text: 'Chart Pengeluaran Logistik',
                        align: 'center',
                    }
                }
                if (chartBarPengeluaranLogistik !== undefined) {
                    chartLogistik.destroy();
                }
                chartBarPengeluaranLogistik = new ApexCharts(document.querySelector("#barPengeluaranLogistik"), opt);
                chartBarPengeluaranLogistik.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}

function barTrouble() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTrouble'),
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
                obj.forEach(function (currentValue, index, arr) {
                    tNilai+=Number(currentValue.nilai);
                    tBarang+=Number(currentValue.jumlah);
                    dtLabel.push(currentValue.label);
                    dtPerolehan.push(currentValue.nilai);
                    dtJumlah.push(currentValue.jumlah);
                    bdPengeluaran+='<tr>' + 
                                    '<td>'+currentValue.label+'</td>' +
                                    '<td class="text-end">'+numeral(currentValue.jumlah)+'</td>' +
                                    '<td class="text-end">'+ numeral(currentValue.nilai) +'</td>' +
                                '</tr>'
                });
                bdPengeluaran+='<tr>' + 
                                '<th class="fw-bold">Total</th>' +
                                '<th class="text-end">'+numeral(tBarang)+'</th>' +
                                '<th class="text-end">'+ numeral(tNilai) +'</th>' +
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
                        name: "Total Trouble IT",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsL,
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
                        text: 'Chart Pengeluaran Logistik',
                        align: 'center',
                    }
                }
                if (chartBarTrouble !== undefined) {
                    chartLogistik.destroy();
                }
                chartBarTrouble = new ApexCharts(document.querySelector("#barTrouble"), opt);
                chartBarTrouble.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}



