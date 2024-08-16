var chartColors = ['#0099FF'];
var chartColorsL = ['#00FFFF'];
var chartColorsTB =['#FC5DFC']


var chartBarPengeluaran;
var chartBarPengeluaranLogistik;
var chartBarTrouble;
var chartBarTroubleBulanan;
var chartBarTroubleData;
var chartBarTroubleBulananData;
var chartBarSosial;
var chartBarSaldoSosial;
var chartBarGiziPembelian;
var chartBarGiziKs;

var chartBarTroubleSarpras;
var chartBarTroubleBulananSarpras;


// $(function () {
//     $(".btn-refresh").click(function () {
//         tableMain.ajax.reload();
//     }); 
//     $("#tabel-barTrouble").hide();
//     $("#tabel-barTroubleSarpras").hide();
//     $("#tabel-barTrouble-Data").hide();
//     // $('#unit-table').DataTable();
//     barPengeluaran();
//     barPengeluaranLogistik();
//     barTrouble();
//     barTroubleBulanan();
//     pieTroubleUnit();
//     barTroubleData();
//     barTroubleBulananData();
//     pieTroubleUnitData();
//     barSosial();
//     barSaldoSosial();
//     barGiziPembelian();
//     barGiziKs();
// //sarpras
//     barTroubleSarpras();
//     barTroubleBulananSarpras();
//     pieTroubleUnitSarpras();
// //Mutu
//     barHomeIndikator();
//     pieChartMutu();
//     pieChartMutuRendah();

//     var tableMain = $('#tableMain').DataTable({
//         bProcessing: true,
//         bServerSide: true,
//         columnDefs: [{
//             "orderable": true,
//             "targets": 2
//         }],
//         lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
//         columns: [
//             {"data": "id"},
//             {"data": "unit"},
//             {"data": "nilai_avg"},
//             {
//                 "data": "nilai_avg",
//                 "render": function(data, type, row) {
//                     var progressColor;
//                     if (data >= 50) {
//                         progressColor = 'green';
//                     } else if (data >= 25) {
//                         progressColor = 'yellow';
//                     } else {
//                         progressColor = 'red';
//                     }
//                     return '<div style="width: 100%; background-color: lightgray; border-radius: 4px;">' +
//                         '<div style="width: ' + data + '%; background-color: ' + progressColor + '; height: 20px; border-radius: 4px; text-align: center; color: white;">'
//                          +data + '%' +
//                         '</div>' +
//                         '</div>';
//                 }
//             }
//         ],
//         order: [
//             [0, "asc"],
//         ],
//         ajax: {
//             url: base_url('home/barIndikatorUnit'),
//             method: 'POST',
//             data: function(d) {
//                 d.bulan_tahun = $('#bulan_tahun').val();  
//             },
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             }
//         },
//         sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
//         oLanguage: datatableLang
//     });

    

//     $('#tableMain tfoot th').each(function () {
//         var title = $('#tableMain tfoot th').eq($(this).index()).text();
//         if (title !== "ID") {
//             $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
//         } else {
//             $(this).html('');
//         }
//     });

//     tableMain.columns().every(function () {
//         var that = this;
//         $('input', this.footer()).on('keyup change', function (ev) {
//             //if (ev.keyCode == 13) { //only on enter keypress (code 13)
//             that
//                 .search(this.value)
//                 .draw();
//             //}
//         });
//     });

//     // Trigger the DataTable update on date change
//     $('#bulan_tahun').on('change', function() {
//         tableMain.ajax.reload();  // Reload the DataTable when the date changes
//     });
   
// });

$(function () {
    // Initialize the DataTable
    var tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "unit"},
            {"data": "nilai_avg"},
            {
                "data": "nilai_avg",
                "render": function(data, type, row) {
                    var progressColor;
                    if (data >= 50) {
                        progressColor = 'green';
                    } else if (data >= 25) {
                        progressColor = 'yellow';
                    } else {
                        progressColor = 'red';
                    }
                    return '<div style="width: 100%; background-color: lightgray; border-radius: 4px;">' +
                        '<div style="width: ' + data + '%; background-color: ' + progressColor + '; height: 20px; border-radius: 4px; text-align: center; color: white;">'
                         +data + '%' +
                        '</div>' +
                        '</div>';
                }
            }
        ],
        order: [[0, "asc"]],
        ajax: {
            url: base_url('home/barIndikatorUnit'),
            method: 'POST',
            data: function(d) {
                // Ambil nilai bulan_tahun dari input dan tambahkan ke parameter request
                d.bulan_tahun = $('#bulan_tahun').val();
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    // Memastikan DataTable di-refresh saat bulan_tahun diubah
    $('#bulan_tahun').on('change', function() {
        tableMain.ajax.reload();  // Reload DataTable ketika bulan_tahun berubah
    });

    // Optional: Event untuk tombol refresh (jika diperlukan)
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

    // Inisialisasi chart lainnya (bila ada)
    barPengeluaran();
    barPengeluaranLogistik();
    barTrouble();
    barTroubleBulanan();
    pieTroubleUnit();
    barTroubleData();
    barTroubleBulananData();
    pieTroubleUnitData();
    barSosial();
    barSaldoSosial();
    barGiziPembelian();
    barGiziKs();

    // Sarpras
    barTroubleSarpras();
    barTroubleBulananSarpras();
    pieTroubleUnitSarpras();

    // Mutu
    barHomeIndikator();
    pieChartMutu();
    pieChartMutuRendah();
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
                        },
                        events: {
                            
                            dataPointSelection: function (event, chartContext, config) {
                                var selectedMonth = config.dataPointIndex; // index dari bulan yang dipilih
                                var selectedMonthName = dtLabel[selectedMonth]; 
                               
                                $.ajax({
                                    type: "GET",
                                    url: base_url('home/getTableBarTrouble'),
                                    data: {
                                        '_token': $('meta[name="csrf-token"]').attr('content'),
                                        'selectedMonth': selectedMonthName 
                                    },
                                    beforeSend: function(){
                                        // Tampilkan loading spinner atau indikator lainnya
                                    },
                                    success: function (response) {
                                        var tableData = '';
                                        $.each(response, function(index, value){
                                            tableData += '<tr>';
                                            tableData += '<td>' + value.nama_barang + '</td>';
                                            tableData += '<td>' + value.unit.nama + '</td>';
                                            tableData += '<td>' + value.tindakan + '</td>';
                                            tableData += '<td>' + value.ket_trouble + '</td>';
                                            tableData += '</tr>';
                                        });
                                        $("#tabel-barTrouble tbody").html(tableData);
                                        $("#tabel-barTrouble").show();
                                    },
                                    error: function (event, textStatus, errorThrown) {
                                        console.log("Error: " + errorThrown);
                                    }
                                });
                                
                                
                            }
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
                        text: 'Chart Trouble IT',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTrouble !== undefined) {
                    chartTrouble.destroy();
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


function barTroubleBulanan() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulanan'),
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
                            foreColor: '#DF07DF',
                            borderColor: '#FF33FF',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Jenis Trouble",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsTB,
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
                        text: 'Jenis Trouble Bulan Ini',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleBulanan !== undefined) {
                    chartTroubleBulanan.destroy();
                }
                chartBarTroubleBulanan = new ApexCharts(document.querySelector("#barTroubleBulanan"), opt);
                chartBarTroubleBulanan.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function pieTroubleUnit() {
    fetch('home/pieTroubleUnit')
    .then(response => response.json())
    .then(data => {
        // Membuat array untuk menyimpan label dan nilai dari data
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Membuat grafik lingkaran menggunakan Chart.js
        const ctx = document.getElementById('pieChart').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah trouble',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
}

function barTroubleData() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleData'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function(){
            $('.body-Pengeluaran-Data').html('');
        },
        success: function (obj) {
            if (obj) {
                var dtLabel = [];
                var dtPerolehan = [];
                var dtJumlah = [];
                var bdPengeluaranData = '';
                var tNilai = 0;
                var tBarang = 0;
                obj.forEach(function (currentValue, index, arr) {
                    tNilai+=Number(currentValue.nilai);
                    tBarang+=Number(currentValue.jumlah);
                    dtLabel.push(currentValue.label);
                    dtPerolehan.push(currentValue.nilai);
                    dtJumlah.push(currentValue.jumlah);
                    bdPengeluaranData+='<tr>' + 
                                    '<td>'+currentValue.label+'</td>' +
                                    '<td class="text-end">'+numeral(currentValue.jumlah)+'</td>' +
                                    '<td class="text-end">'+ numeral(currentValue.nilai) +'</td>' +
                                '</tr>'
                });
                bdPengeluaranData+='<tr>' + 
                                '<th class="fw-bold">Total</th>' +
                                '<th class="text-end">'+numeral(tBarang)+'</th>' +
                                '<th class="text-end">'+ numeral(tNilai) +'</th>' +
                            '</tr>';
                $('.body-Pengeluaran-Data').html(bdPengeluaranData);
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
                        },
                        events: {
                            
                            dataPointSelection: function (event, chartContext, config) {
                                var selectedMonth = config.dataPointIndex; // index dari bulan yang dipilih
                                var selectedMonthName = dtLabel[selectedMonth];
                                $.ajax({
                                    type: "GET",
                                    url: base_url('home/getTableBarTroubleData'),
                                    data: {
                                        '_token': $('meta[name="csrf-token"]').attr('content'),
                                        'selectedMonth': selectedMonthName 
                                    },
                                    beforeSend: function(){
                                        // Tampilkan loading spinner atau indikator lainnya
                                    },
                                    success: function (response) {
                                        var tableData = '';
                                        $.each(response, function(index, value){
                                            tableData += '<tr>';
                                            tableData += '<td>' + value.aplikasi.nama + '</td>';
                                            tableData += '<td>' + value.unit.nama + '</td>';
                                            tableData += '<td>' + value.tindakan + '</td>';
                                            tableData += '<td>' + value.ket_trouble + '</td>';
                                            tableData += '</tr>';
                                        });
                                        $("#tabel-barTrouble-Data tbody").html(tableData);
                                        $("#tabel-barTrouble-Data").show();
                                    },
                                    error: function (event, textStatus, errorThrown) {
                                        console.log("Error: " + errorThrown);
                                    }
                                });
                                
                                
                            }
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
                        name: "Total Trouble Aplikasi",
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
                        text: 'Chart Trouble IT Aplikasi',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleData !== undefined) {
                    chartTroubleData.destroy();
                }
                chartBarTroubleData = new ApexCharts(document.querySelector("#barTroubleData"), opt);
                chartBarTroubleData.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function barTroubleBulananData() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulananData'),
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
                            foreColor: '#DF07DF',
                            borderColor: '#FF33FF',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Jenis Trouble Aplikasi",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsTB,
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
                        text: 'Jenis Trouble Aplikasi Bulan Ini',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleBulananData !== undefined) {
                    chartTroubleBulananData.destroy();
                }
                chartBarTroubleBulananData = new ApexCharts(document.querySelector("#barTroubleBulananData"), opt);
                chartBarTroubleBulananData.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function pieTroubleUnitData() {
    fetch('home/pieTroubleUnitData')
    .then(response => response.json())
    .then(data => {
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        const ctx = document.getElementById('pieChartData').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah trouble',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
}

function barSosial() {
    $.ajax({
        type: "GET",
        url: base_url('home/barSosial'),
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
                        text: 'Hasil pengumpulan Sosial',
                        align: 'center',
                    }
                }

               
                
                if (chartBarSosial !== undefined) {
                    chartSosial.destroy();
                }
                chartBarSosial = new ApexCharts(document.querySelector("#barSosial"), opt);
                chartBarSosial.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}

function barSaldoSosial() {
    $.ajax({
        type: "GET",
        url: base_url('home/barSaldoSosial'),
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
                        name: "Sisa saldo",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsTB,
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
                        text: 'Saldo yang Ada di sosial',
                        align: 'center',
                    }
                }

               
                
                if (chartBarSaldoSosial !== undefined) {
                    chartSaldoSosial.destroy();
                }
                chartBarSaldoSosial = new ApexCharts(document.querySelector("#barSaldoSosial"), opt);
                chartBarSaldoSosial.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}

function barGiziPembelian() {
    $.ajax({
        type: "GET",
        url: base_url('home/barGiziPembelian'),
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
                        name: "Total Pengeluaran per bulan Gizi",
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
                        text: 'Pengeluran Gizi Tahunan',
                        align: 'center',
                    }
                }

               
                
                if (chartBarGiziPembelian !== undefined) {
                    chartGiziPembelian.destroy();
                }
                chartBarGiziPembelian = new ApexCharts(document.querySelector("#barGiziPembelian"), opt);
                chartBarGiziPembelian.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}

function barGiziKs() {
    $.ajax({
        type: "GET",
        url: base_url('home/barGiziKs'),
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
                        name: "Total Pengeluaran per bulan",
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
                        text: 'Pendapatan Gizi dari Ks mart',
                        align: 'center',
                    }
                }

               
                
                if (chartBarGiziKs !== undefined) {
                    chartGiziKs.destroy();
                }
                chartBarGiziKs = new ApexCharts(document.querySelector("#barGiziKs"), opt);
                chartBarGiziKs.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function barTroubleSarpras() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleSarpras'),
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
                        },
                        events: {
                            
                            dataPointSelection: function (event, chartContext, config) {
                                var selectedMonth = config.dataPointIndex; 
                                var selectedMonthName = dtLabel[selectedMonth]; 
                               
                                $.ajax({
                                    type: "GET",
                                    url: base_url('home/getTableBarTroubleSarpras'),
                                    data: {
                                        '_token': $('meta[name="csrf-token"]').attr('content'),
                                        'selectedMonth': selectedMonthName 
                                    },
                                    beforeSend: function(){
                                        // Tampilkan loading spinner atau indikator lainnya
                                    },
                                    success: function (response) {
                                        var tableData = '';
                                        $.each(response, function(index, value){
                                            tableData += '<tr>';
                                            tableData += '<td>' + value.nama_barang + '</td>';
                                            tableData += '<td>' + value.unit.nama + '</td>';
                                            tableData += '<td>' + value.tindakan + '</td>';
                                            tableData += '<td>' + value.ket_trouble + '</td>';
                                            tableData += '</tr>';
                                        });
                                        $("#tabel-barTroubleSarpras tbody").html(tableData);
                                        $("#tabel-barTroubleSarpras").show();
                                    },
                                    error: function (event, textStatus, errorThrown) {
                                        console.log("Error: " + errorThrown);
                                    }
                                });
                                
                                
                            }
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
                        name: "Total Trouble Sarpras",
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
                        text: 'Chart Trouble Sarpras',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleSarpras !== undefined) {
                    chartTroubleSarpras.destroy();
                }
                chartBarTroubleSarpras = new ApexCharts(document.querySelector("#barTroubleSarpras"), opt);
                chartBarTroubleSarpras.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function barTroubleBulananSarpras() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulananSarpras'),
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
                            foreColor: '#DF07DF',
                            borderColor: '#FF33FF',
                          },
                    },
                    labels: dtLabel,
                    series: [{
                        name: "Jenis Trouble",
                        type: 'bar',
                        data: dtPerolehan,
                    }],
                    
                    colors: chartColorsTB,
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
                        text: 'Jenis Trouble Bulan Ini',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleBulananSarpras !== undefined) {
                    chartTroubleBulanan.destroy();
                }
                chartBarTroubleBulananSarpras = new ApexCharts(document.querySelector("#barTroubleBulananSarpras"), opt);
                chartBarTroubleBulananSarpras.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function pieTroubleUnitSarpras() {
    fetch('home/pieTroubleUnitSarpras')
    .then(response => response.json())
    .then(data => {
        // Membuat array untuk menyimpan label dan nilai dari data
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Membuat grafik lingkaran menggunakan Chart.js
        const ctx = document.getElementById('pieChartSarpras').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah trouble',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
}


function barHomeIndikator() {
    var bulanTahun = $('#bulan_tahun').val();

    $.ajax({
        type: "GET",
        url: base_url('home/barHomeIndikator'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'), 
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#line-penilaian-indikator').html('');
        },
        success: function(data) {
            if (data) {
                var categories = [];
                var seriesData = [];

                data.forEach(function(item) {
                    categories.push(item.nama);
                    seriesData.push(parseFloat(item.nilai));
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
                        categories: categories,
                    },
                    series: [{
                        name: 'Nilai',
                        data: seriesData,
                        color: chartColors[0] // Assuming you have an array of colors defined as chartColors
                    }],
                    grid: {
                        show: true,
                    },
                    yaxis: {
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
                                return '' + val.toFixed(2);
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
                        text: 'Grafik Hasil Indikator',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-indikator"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}


function pieChartMutu() {
    fetch('home/pieChartMutu')
    .then(response => response.json())
    .then(data => {
        // Extract labels and values from the data
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the pie chart using Chart.js
        const ctx = document.getElementById('pieChartMutu').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah trouble',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Jumlah trouble',
                        padding: {
                            top: 10,
                            bottom: 30
                        }
                    }
                }
            }
        });
    });
}



function pieChartMutuRendah() {
    fetch('home/pieChartMutuRendah')
    .then(response => response.json())
    .then(data => {
        // Extract labels and values from the data
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the pie chart using Chart.js
        const ctx = document.getElementById('pieChartMutuRendah').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah trouble',
                    data: values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Jumlah trouble',
                        padding: {
                            top: 10,
                            bottom: 30
                        }
                    }
                }
            }
        });
    });
}





 




