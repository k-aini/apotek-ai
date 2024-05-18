
var chartColors = ['#008FFB', '#00E396', '#FEB019', '#FF4560', '#775DD0'];
var chartBarPpiCuci;

$(function () {
    barPpiCuci();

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

    // $('#bulan_tahun').datepicker({
    //     language: 'en',
    //     minView: 'months',
    //     view: 'months',
    //     dateFormat: 'mm yyyy',
    //     onSelect: function(formattedDate, date, inst) {
    //         $('#bulan_tahun').val(formattedDate);
    //         tableDetail.ajax.reload();
    //         selectedDate = formattedDate; // Set selected date
    //         barPpiCuci(); // Reload DataTables when date is selected
    //     }
    // });

        $('#bulan_tahun').datepicker({
            language: 'en',
            minView: 'months',
            view: 'months',
            dateFormat: 'mm-yyyy',
            onSelect: function(formattedDate, date, inst) {
                selectedDate = formattedDate; // Set selected date
                barPpiCuci(); // Panggil fungsi untuk memuat ulang grafik
            }
        }).data('datepicker').selectDate(new Date()); // Set nilai default
    
        // Set nilai default ke input tanggal dalam format m-Y
        var defaultDate = new Date();
        var formattedDefaultDate = ("0" + (defaultDate.getMonth() + 1)).slice(-2) + "-" + defaultDate.getFullYear();
        $('#bulan_tahun').val(formattedDefaultDate);
    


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
            beforeSend: function () {
                if (tableDetail.hasOwnProperty('settings')) {
                    tableDetail.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('ppi/tableDetail'),
            data: function (d) {
                d.id = $("#tindakan_id").val(),
                d.unit = $("#unit_id").val(),
                d.tgl=$("#bulan_tahun").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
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
    var bulanTahun = $('#bulan_tahun').val(); // Ambil nilai bulan dan tahun

    $.ajax({
        type: "GET",
        url: base_url('ppi/barPpiCuci'),
        data: {
            '_token': $('meta[name="csrf-token"]').attr('content'),
            'unit_id': unitId,
            'bulan_tahun': bulanTahun // Kirim parameter bulan dan tahun
        },
        beforeSend: function() {
            $('#line-penilaian-unit').html(''); // Kosongkan konten grafik sebelum memuat ulang
        },
        success: function (data) {
            if (data) {
                var seriesData = {};
                var categories = [];

                // Generate categories array dengan tanggal dari 1 hingga 31
                for (var i = 1; i <= 31; i++) {
                    categories.push(i.toString());
                }

                // Proses data
                data.forEach(function(item) {
                    if (!seriesData[item.nama]) {
                        seriesData[item.nama] = {
                            name: item.nama,
                            data: new Array(31).fill(null), // Buat array null dengan panjang 31
                            color: chartColors[categories.indexOf(item.hari.toString()) % chartColors.length]
                        };
                    }
                    var tanggal = parseInt(item.hari);
                    var index = tanggal - 1; // Indeks dimulai dari 0
                    seriesData[item.nama].data[index] = parseFloat(item.rata_rata); // Set nilai pada indeks yang sesuai
                });

                // Hapus data yang semuanya null
                for (var key in seriesData) {
                    seriesData[key].data = seriesData[key].data.map(value => value !== null ? value : 0);
                }

                // Konversi objek menjadi array
                var seriesArray = Object.values(seriesData);

                // Konfigurasi grafik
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
                        formatter: function (val, opt) {
                            return val !== 0 ? val : '';
                        },
                        background: {
                            enabled: true,
                            foreColor: '#000',
                            borderColor: '#ff0000',
                        },
                    },
                    xaxis: {
                        categories: categories // Atur categories array ke sumbu x
                    },
                    series: seriesArray,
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
                                return val !== 0 ? val : '';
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

                // Render grafik
                var lineChart = new ApexCharts(document.querySelector("#line-penilaian-unit"), options);
                lineChart.render();
            }
        },
        error: function (event, textStatus, errorThrown) {
            console.error("Error: ", textStatus, errorThrown);
        }
    });
}













    

 

