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
var chartBarTroubleAtem;
var chartBarTroubleBulananAtem;


$(function () {

    // Optional: Event untuk tombol refresh (jika diperlukan)
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        
    });
    //console.log("DOM is ready");

    $('#prosesButton').on('click', function() {
        const bulanTahun = $('#bulan_tahun').val();
        console.log("Proses button clicked with date: " + bulanTahun);

        if (typeof tableMain !== 'undefined') {
            tableMain.ajax.reload(null, false);
        }
        if (typeof barTroubleBulanan === 'function') {
            barTroubleBulanan();
        }
        if (typeof barTroubleBulananData === 'function') {
            barTroubleBulananData();
         }
        if (typeof pieTroubleUnit === 'function') {
            pieTroubleUnit();
        }
        if (typeof pieTroubleUnitData === 'function') {
            pieTroubleUnitData();
         }

         if (typeof pieTroubleUnitSarpras === 'function') {
            pieTroubleUnitSarpras();
         }
         if (typeof barTroubleBulananSarpras === 'function') {
            barTroubleBulananSarpras();
         }
         if (typeof barMaintenanceSarpras === 'function') 
            {
            barMaintenanceSarpras();
            }
    //______________________Atem_________________________
         if (typeof pieTroubleUnitAtem === 'function') {
            pieTroubleUnitAtem();
         }
         if (typeof barTroubleBulananAtem === 'function') {
            barTroubleBulananAtem();
         }
         if (typeof barMaintenanceAtem === 'function') 
            {
            barMaintenanceAtem();
            }


         if (typeof barHomeIndikator === 'function') {
            barHomeIndikator();
         }
         if (typeof barMaintenance === 'function') {
            barMaintenance();
        }
    });



    // Inisialisasi chart lainnya (bila ada)
    barPengeluaran();
    barPengeluaranLogistik();
    barTrouble();
    barTroubleBulanan();
    pieTroubleUnit();
    barMaintenance();
    barTroubleData();
    barTroubleBulananData();
    pieTroubleUnitData();
    //sosial
    barSosial();
    barSaldoSosial();
    //gizi
    barGiziPembelian();
    barGiziKs();

    // Sarpras
    barTroubleSarpras();
    barTroubleBulananSarpras();
    pieTroubleUnitSarpras();
    barMaintenanceSarpras();

    // Atem
    barTroubleAtem();
    barTroubleBulananAtem();
    pieTroubleUnitAtem();
    barMaintenanceAtem();

    // Mutu
    barHomeIndikator();
   // pieChartMutu();
    //pieChartMutuRendah();


    initializeTableDetail();

    
    

});




function initializeTableDetail() {
    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "unit_id"},
            {"data": "nama"},
            {"data": "nama_indikator"},
            {
                "data": "capaian",
                "render": function(data, type, row) {
                    if (row.is_previous_month == 1) {
                        return '';
                    } else if (row.is_previous_month == 0&& row.validasi_pj==0) {
                        return 'Progress';
                    } else if (data === null || data === "") {
                        return '<button class="btn btn-success btn-sm">Tepat Waktu</button>';
                    } else {
                        return data;
                    }
                }
            },
            {
                "data": "telat",
                "render": function(data, type, row) {
                    if (row.is_previous_month == 1) {
                        return '<button class="btn btn-warning btn-sm">BELUM MENGIRIM</button>';
                    } else if (data === null) {
                        return '<button class="btn btn-warning btn-sm">BELUM MENGIRIM</button>';
                    } else if (data == 1&&ow.validasi_pj==1) {
                        return '<button class="btn btn-danger btn-sm">TELAT</button>';
                    } else if (data == 1&&row.validasi_pj==0) {
                        return '<button class="btn btn-warning btn-sm">PROGRESS</button>';
                    } else {
                        return '<button class="btn btn-success btn-sm">Tepat Waktu</button>';
                    }
                }
            }
        ],
        order: [[0, "asc"]],
        ajax: {
            url: base_url('home/barIndikatorUnit'),
            method: 'POST',
            data: function(d) {
                d.bulan_tahun = $('#bulan_tahun').val();
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang,
        
        
        rowCallback: function(row, data) {
            if (data.telat === null) {
                $(row).css('background-color', 'yellow !important'); // Yellow for 'BELUM MENGIRIM'
            } else if (data.telat == 1) {
                $(row).css('background-color', 'red !important'); // Red for late submission
            } else {
                $(row).css('background-color', 'green !important'); // Green for on-time submission or empty capaian
            }
        }
    });
    $('#tableMain tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
}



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
    var bulanTahun = $('#bulan_tahun').val();
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulanan'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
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
                    chartBarTroubleBulanan.destroy();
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


let pieTroubleUnitInstance = null;

function pieTroubleUnit() {
    var bulanTahun = $('#bulan_tahun').val();

    fetch('home/pieTroubleUnit?bulan_tahun=' + bulanTahun)
    .then(response => response.json())
    .then(data => {
        // Destroy existing chart instance if it exists
        if (pieTroubleUnitInstance) {
            pieTroubleUnitInstance.destroy();
        }

        // Prepare data for the new chart
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the new pie chart
        const ctx = document.getElementById('pieChart').getContext('2d');
        pieTroubleUnitInstance = new Chart(ctx, {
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
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
                    }
                }
            }
        });
    });
}



function barMaintenance() {
    var bulanTahun = $('#bulan_tahun').val();

    $.ajax({
        type: "GET",
        url: base_url('home/barMaintenance'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#maintenance').html(''); // Clear chart container
        },
        success: function(data) {
            if (data) {
                var seriesData = [];
                var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                // Group data by 'nama'
                var groupedData = {};
                data.forEach(function(item) {
                    if (!groupedData[item.nama]) {
                        groupedData[item.nama] = Array(12).fill(0); // 12 months
                    }
                    var monthIndex = parseInt(item.bulan) - 1;
                    groupedData[item.nama][monthIndex] = parseFloat(item.jumlah);
                });

                // Push each 'nama' into seriesData
                Object.keys(groupedData).forEach(function(nama) {
                    seriesData.push({
                        name: nama,
                        data: groupedData[nama]
                    });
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
                    series: seriesData, // Multiple lines, one for each 'nama'
                    colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0', '#546E7A', '#26A69A', '#D10CE8'], // Custom colors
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
                                formatter: function(seriesName) {
                                    return seriesName + ' Maintenance';
                                },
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

                var lineChart = new ApexCharts(document.querySelector("#maintenance"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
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
    var bulanTahun = $('#bulan_tahun').val();
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulananData'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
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
                    chartBarTroubleBulananData.destroy();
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

let pieTroubleUnitDataInstance = null;

function pieTroubleUnitData() {
    var bulanTahun = $('#bulan_tahun').val();

    fetch('home/pieTroubleUnitData?bulan_tahun=' + bulanTahun)
    .then(response => response.json())
    .then(data => {
        // Destroy existing chart instance if it exists
        if (pieTroubleUnitDataInstance) {
            pieTroubleUnitDataInstance.destroy();
        }

        // Prepare data for the new chart
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the new pie chart
        const ctx = document.getElementById('pieChartData').getContext('2d');
        pieTroubleUnitDataInstance = new Chart(ctx, {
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
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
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
    var bulanTahun = $('#bulan_tahun').val();
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulananSarpras'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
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
                    chartBarTroubleBulananSarpras.destroy();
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

let pieTroubleUnitSarprasInstance= null;


function pieTroubleUnitSarpras() {
    var bulanTahun = $('#bulan_tahun').val();

    fetch('home/pieTroubleUnitSarpras?bulan_tahun=' + bulanTahun)
    .then(response => response.json())
    .then(data => {
        // Destroy existing chart instance if it exists
        if (pieTroubleUnitSarprasInstance) {
            pieTroubleUnitSarprasInstance.destroy();
        }

        // Prepare data for the new chart
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the new pie chart
        const ctx = document.getElementById('pieChartSarpras').getContext('2d');
        pieTroubleUnitSarprasInstance = new Chart(ctx, {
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
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
                    }
                }
            }
        });
    });
}

function barTroubleAtem() {
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleAtem'),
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
                                    url: base_url('home/getTableBarTroubleAtem'),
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
                                        $("#tabel-barTroubleAtem tbody").html(tableData);
                                        $("#tabel-barTroubleAtem").show();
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
                        name: "Total Trouble ATEM",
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
                        text: 'Chart Trouble ATEM',
                        align: 'center',
                    }
                }

               
                
                if (chartBarTroubleAtem !== undefined) {
                    chartTroubleAtem.destroy();
                }
                chartBarTroubleAtem = new ApexCharts(document.querySelector("#barTroubleAtem"), opt);
                chartBarTroubleAtem.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}


function barTroubleBulananAtem() {
    var bulanTahun = $('#bulan_tahun').val();
    $.ajax({
        type: "GET",
        url: base_url('home/barTroubleBulananAtem'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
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

               
                
                if (chartBarTroubleBulananAtem !== undefined) {
                    chartBarTroubleBulananAtem.destroy();
                }
                chartBarTroubleBulananAtem = new ApexCharts(document.querySelector("#barTroubleBulananAtem"), opt);
                chartBarTroubleBulananAtem.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, textStatus);
        }
    });
}

let pieTroubleUnitAtemInstance= null;


function pieTroubleUnitAtem() {
    var bulanTahun = $('#bulan_tahun').val();

    fetch('home/pieTroubleUnitAtem?bulan_tahun=' + bulanTahun)
    .then(response => response.json())
    .then(data => {
        // Destroy existing chart instance if it exists
        if (pieTroubleUnitAtemInstance) {
            pieTroubleUnitAtemInstance.destroy();
        }

        // Prepare data for the new chart
        const labels = data.map(d => d.label);
        const values = data.map(d => d.nilai);
        
        // Create the new pie chart
        const ctx = document.getElementById('pieChartAtem').getContext('2d');
        pieTroubleUnitAtemInstance = new Chart(ctx, {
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
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw;
                            }
                        }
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
                        color: chartColors[0] 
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


function barMaintenanceAtem() {
    var bulanTahun = $('#bulan_tahun').val();

    $.ajax({
        type: "GET",
        url: base_url('home/barMaintenanceAtem'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#maintenanceAtem').html(''); 
        },
        success: function(data) {
            if (data) {
                var seriesData = [];
                var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

              
                var groupedData = {};
                data.forEach(function(item) {
                    if (!groupedData[item.nama]) {
                        groupedData[item.nama] = Array(12).fill(0); 
                    }
                    var monthIndex = parseInt(item.bulan) - 1;
                    groupedData[item.nama][monthIndex] = parseFloat(item.jumlah);
                });

           
                Object.keys(groupedData).forEach(function(nama) {
                    seriesData.push({
                        name: nama,
                        data: groupedData[nama]
                    });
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
                    colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0', '#546E7A', '#26A69A', '#D10CE8'], // Custom colors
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
                                formatter: function(seriesName) {
                                    return seriesName + ' MaintenanceAtem';
                                },
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Maintenance Bulanan',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#maintenanceAtem"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}

function barMaintenanceSarpras() {
    var bulanTahun = $('#bulan_tahun').val();

    $.ajax({
        type: "GET",
        url: base_url('home/barMaintenanceSarpras'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'bulan_tahun': bulanTahun
        },
        beforeSend: function() {
            $('#maintenanceSarpras').html(''); 
        },
        success: function(data) {
            if (data) {
                var seriesData = [];
                var categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

               
                var groupedData = {};
                data.forEach(function(item) {
                    if (!groupedData[item.nama]) {
                        groupedData[item.nama] = Array(12).fill(0); 
                    }
                    var monthIndex = parseInt(item.bulan) - 1;
                    groupedData[item.nama][monthIndex] = parseFloat(item.jumlah);
                });

               
                Object.keys(groupedData).forEach(function(nama) {
                    seriesData.push({
                        name: nama,
                        data: groupedData[nama]
                    });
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
                    colors: ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0', '#546E7A', '#26A69A', '#D10CE8'], // Custom colors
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
                                formatter: function(seriesName) {
                                    return seriesName + ' MaintenanceSarpras';
                                },
                            },
                        },
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    title: {
                        text: 'Grafik Maintenance Bulanan',
                        align: 'center',
                    }
                };

                var lineChart = new ApexCharts(document.querySelector("#maintenanceSarpras"), options);
                lineChart.render();
            }
        },
        error: function(event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}




 




