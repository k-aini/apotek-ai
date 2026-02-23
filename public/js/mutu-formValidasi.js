
var chartColors = ['#008FFB', '#00E396'];
var chartColorsApd = ['#FEB019', '#FF4560', '#775DD0','#008FFB', '#00E396'];
var chartColorsTangan = ['#EE5DFC', '#06FEF7', '#06FE60','#1DFE06', '#D8FE06','#FE8D06','#FB3232'];

var chartBarIndikator;






$(function () {
    $(".btn-submit").click(function () {
        var id = $(this).data('id'); 
        Verifikasi(id); 
    });
    
    $(".btn-batal-kirim").click(function () {
        var id = $(this).data('id'); 
        var bulan = $(this).data('bulan');
        var tahun = $(this).data('tahun');
        var id_ind = $(this).data('id_ind');
        batalKirim(id,bulan,tahun,id_ind); 
    });
    
    $(".btn-edit").click(function () {
        var id      = $(this).data('id');
        var doo     = $(this).data('do');
        var action  = $(this).data('action');
        var plan    = $(this).data('plan');
        var cek     = $(this).data('cek');
        var langkah = $(this).data('langkah');
        var masalah = $(this).data('masalah');
        var upaya   = $(this).data('upaya');
        submit(id, doo, action, plan, cek, langkah, masalah, upaya);  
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


// function submit() {
    
//     $("#form_validasi").ajaxForm({
        
//         type: "POST",
//         url: $("#form_validasi").attr('action'),
//         data: {
//             "request": true
//         },
        
//         beforeSend: function (result) {
//             console.log("Sending request...");
//             disabled();
//         },
//         success: function (obj) {
//             console.log("Success: ", obj);
//             enabled();
//             if (obj.metadata.code === 200) {
//                 toastbs(obj.metadata.message, 'Berhasil', 'success');
//                 tableMain.ajax.reload();
//                 $('#form_validasi').modal("hide");
//             } else {
//                 toastbs(obj.metadata.message, 'Kesalahan', 'error');
//             }
//         },
//         error: function (event, textStatus, errorThrown) {
//             console.log("Error: ", errorThrown);
//             enabled();
//             pharseError(event, errorThrown);
//         }
//     });
// }

function submit(id,doo,action,plan,cek,langkah,masalah,upaya) {
    plan = document.getElementById('plan').value; 
    doo = document.getElementById('do').value;     
    action = document.getElementById('action').value; 
    cek = document.getElementById('cek').value;       
    langkah = document.getElementById('langkah').value; 
    masalah = document.getElementById('masalah').value; 
    upaya = document.getElementById('upaya').value; 
    swal({
        title: "Konfirmasi Edit",
        text: "Data yang dibatalkan, tidak dapat dikembalikan, Unit terkait harus input ulang PDCA!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('indikator/editKirimKaru'),
                data: {
                    "id"        : id,
                    "do"        :doo,
                    "action"    :action,
                    "plan"      :plan,
                    "cek"       :cek,
                    "langkah"   :langkah,
                    "masalah"   :masalah,
                    "upaya"     :upaya,
                    "stat": "Batal Kirim",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        $('#do').val(obj.data.do);
                        $('#action').val(obj.data.action);
                        $('#plan').val(obj.data.plan);
                        $('#cek').val(obj.data.cek);
                        $('#langkah').val(obj.data.langkah);
                        $('#masalah').val(obj.data.masalah);
                        $('#upaya').val(obj.data.upaya);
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


function batalKirim(id,bulan,tahun,id_ind) {
    swal({
        title: "Konfirmasi Batal Kirim",
        text: "Data yang dibatalkan, tidak dapat dikembalikan, Unit terkait harus input ulang PDCA!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('indikator/batalKirimKaru'),
                data: {
                    "id": id,
                    "bulan": bulan, 
                    "tahun": tahun,
                    "id_ind": id_ind,
                    "stat": "Batal Kirim",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        tableMain.ajax.reload();
                        $('#form_validasi').modal("hide");
                        $('#form-modal').modal("hide");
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

function Verifikasi(id) {
    swal({
        title: "Konfirmasi Verifikasi",
        text: "Sebelum Klik Verifikasi, Mohon di cek dengan teliti?",
        icon: "success",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('indikator/insertIndikatorvalidasi'),
                data: {
                    "id": id,
                    "stat": "Verifikasi",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        tableMain.ajax.reload();
                        $('#form_validasi').modal("hide");
                        $('#form-modal').modal("hide");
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



// function submit() {
//     $("#form_validasi").ajaxForm({
//         type: "POST",
//         url: $("#form_validasi").attr('action'),
//         data: {
//             "request": true
//         },
//         beforeSend: function (result) {
//             disabled();
//         },
//         success: function (obj) {
//             enabled();
//             if (obj.metadata.code === 200) {
//                 toastbs(obj.metadata.message, 'Berhasil', 'success');
//                 tableMain.ajax.reload();
//                 $('#form_validasi').modal("hide");
//             } else {
//                 toastbs(obj.metadata.message, 'Kesalahan', 'error');
//             }
//         },
//         error: function (event, textStatus, errorThrown) {
//             enabled();
//             pharseError(event, errorThrown);
//         }
//     });
// }


// function batalKirim(id) {
//     swal({
//         title: "Konfirmasi Batal Kirim",
//         text: "Data yang dibatalkan, tidak dapat dikembalikan, Unit terkait harus input ulang PDCA!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('indikator/batalKirimKaru'),
//                 data: {
//                     "id": id
//                     , "stat": "Batal Kirim"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         $('#form_modal').modal("hide");
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                     } else {
//                         toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                     }
//                 },
//                 error: function (event, textStatus, errorThrown) {
//                     pharseError(event, errorThrown);
//                 }
//             });
//         }
//     });
// }


// function Verifikasi(id) {
//     swal({
//         title: "Konfirmasi Verifikasi",
//         text: "Sebelum Klik Verifikasi, Mohon di cek dengan teliti?",
//         icon: "success",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('indikator/insertIndikatorvalidasi'),
//                 data: {
//                     "id": id
//                     , "stat": "Batal Kirim"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         $('#form_modal').modal("hide");
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                     } else {
//                         toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                     }
//                 },
//                 error: function (event, textStatus, errorThrown) {
//                     pharseError(event, errorThrown);
//                 }
//             });
//         }
//     });
// }
















    

 

