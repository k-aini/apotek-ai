
$(function () {        
    $(".btn-export").click(function () {
        submit();
    });
    $(".btn-refresh").click(function () {
        tableExIdo.ajax.reload();
    });

                tableExIdo = $('#tableExIdo').DataTable({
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
                        {"data": "jam_mulai"},
                        {"data": "jam_akhir"},
                        {"data": "antibiotik"},
                        {"data": "diagnosa"},    
                        {"data": "btn"}
                    ],
                    order: [
                        [3, "asc"],
                    ],
                    // ajax: {
                    //     headers: {
                    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    //     },
                    //     beforeSend: function () {
                    //         if (tableExIdo.hasOwnProperty('settings')) {
                    //             tableExIdo.settings()[0].jqXHR.abort();
                    //         }
                    //     },
                    //     url: base_url('ppi/tableExIdo'),
                    //     method: 'POST',
                    //     data: function (d) {
                    //         d.jenis_ok = $("#jenis_ok").val();
                    //         d.tgl = $("#bulan_tahun_ido").val();
                    //     }
                    // },

                    ajax: {
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function () {
                            if (tableExIdo.hasOwnProperty('settings')) {
                                tableExIdo.settings()[0].jqXHR.abort();
                            }
                        },
                        url: base_url('ppi/tableExIdo'),
                        method: 'POST',
                        data: function (d) {
                            d.jenis_ok = $("#jenis_ok_ex").val();
                            d.tgl = $("#bulan_tahun_ido_ex").val();
                        },
                    },
                    
                    sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                    oLanguage: datatableLang
                });
                
                // Pengaturan pencarian pada footer
                $('#tableExIdo tfoot th').each(function () {
                    var title = $(this).text();
                    if (title !== "ID") {
                        $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                    } else {
                        $(this).html('');
                    }
                });
                
                // Event untuk input pencarian di footer
                tableExIdo.columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change', function () {
                        that.search(this.value).draw();
                    });
                });
                
                // Event untuk perubahan pada dropdown jenis_ok
                $('#jenis_ok_ex').on('change', function() {
                    var jenis_ok_ex = $(this).val();
                    tableExIdo.ajax.reload();
                });

                $('#bulan_tahun_ido_ex').datepicker({
                    language: 'en',
                    minView: 'months',
                    view: 'months',
                    dateFormat: 'mm-yyyy',
                    startDate: new Date(),
                    onSelect: function(dateText, inst) {
                        tableExIdo.ajax.reload();
                    }
                });
            
                
                

});

function submit() {
    swal({
        title: "Konfirmasi Export",
        text: "Data sudah di export, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('ppi/export'),
                data: {
                    "stat": "export",
                    'bulan_tahun_ido_ex': $('#bulan_tahun_ido_ex').val(),
                    'jenis_ok_ex': $('#jenis_ok_ex').val(),
                    '_token': $('meta[name="csrf-token"]').attr('content')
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

// function submit() {
//     swal({
//         title: "Konfirmasi Export",
//         text: "Data sudah di export, tidak dapat dikembalikan!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('ppi/export'),
//                 data: {
//                      "stat": "export"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         $(".btn-refresh").click();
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

function insertExOk(id) {
    swal({
        title: "Konfirmasi Transfer",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('ppi/insertExOk'),
                data: {
                    "id": id,
                    "stat": "validate",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    disabled();
                },
                success: function (response) {
                    enabled();
                    if (response.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(response.metadata.message, 'Berhasil', 'success');
                        tableExIdo.ajax.reload();
                    } else {
                        toastbs(response.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    parseError(event, errorThrown);
                }
            });
        }
    });
}

function insertExVk(id) {
    swal({
        title: "Konfirmasi Transfer",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('ppi/insertExVk'),
                data: {
                    "id": id,
                    "stat": "validate",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    disabled();
                },
                success: function (response) {
                    enabled();
                    if (response.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(response.metadata.message, 'Berhasil', 'success');
                        tableExIdo.ajax.reload();
                    } else {
                        toastbs(response.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    parseError(event, errorThrown);
                }
            });
        }
    });
}

function insertExRj(id) {
    swal({
        title: "Konfirmasi Transfer",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('ppi/insertExRj'),
                data: {
                    "id": id,
                    "stat": "validate",
                    '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    disabled();
                },
                success: function (response) {
                    enabled();
                    if (response.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(response.metadata.message, 'Berhasil', 'success');
                        tableExIdo.ajax.reload();
                    } else {
                        toastbs(response.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    parseError(event, errorThrown);
                }
            });
        }
    });
}












    

 

