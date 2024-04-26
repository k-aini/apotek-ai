
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        tableMain2.ajax.reload();
        tableMain3.ajax.reload();
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3], [3]], 
        columns: [
            {"data": "idMutasi"},
            {"data": "brgKode"},
            {"data": "brgNama"},
            {"data": "tgl_mutasi"},
            {"data": "qty"},
            {"data": "unitAwal"},
            {"data": "unitTujuan"},
            {"data": "status"},
            {"data": "ApprovalKet"}, 
            {"data": "btn"},
            {"data": "btn2"}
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
            url: base_url('approvalmutasilogistik/tableMain'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    tableMain2 = $('#tableMain2').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3], [3]],
        columns: [
            {"data": "idMutasi"},
            {"data": "brgKode"},
            {"data": "brgNama"},
            {"data": "tgl_mutasi"},
            {"data": "qty"},
            {"data": "unitAwal"},
            {"data": "unitTujuan"},
            {"data": "status"},
            {"data": "kondisi"},
            {"data": "btn"},
            {"data": "btn2"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain2.hasOwnProperty('settings')) {
                    tableMain2.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('approvalmutasilogistik/tableMain2'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    tableMain3 = $('#tableMain3').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3], [3]],
        columns: [
            {"data": "idMutasi"}, 
            {"data": "brgKode"},
            {"data": "brgNama"},
            {"data": "tgl_mutasi"},
            {"data": "qty"},
            {"data": "unitAwal"},
            {"data": "unitTujuan"},
            {"data": "status"},
            {"data": "ApprovalKet"},
            {"data": "btn"},
            {"data": "btn2"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableMain3.hasOwnProperty('settings')) {
                    tableMain3.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('approvalmutasilogistik/tableMain3'),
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

    $('#tableMain2 tfoot th').each(function () {
        var title = $('#tableMain2 tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain2.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableMain3 tfoot th').each(function () {
        var title = $('#tableMain3 tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMain3.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });
});


function approvedata(id, status, role,id_masuk) {
    swal({
        title: "Konfirmasi Approved",
        text: "Pastikan data sudah sesuai sebelum approve!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('approvalmutasilogistik/approveData'),
                data: {
                    "id": id,
                    "role": role
                    ,"id_masuk":id_masuk
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        switch (status) {
                            case 1:
                                tableMain.ajax.reload();
                              break;
                            case 2:
                                tableMain2.ajax.reload();
                              break;
                            case 3:
                                tableMain3.ajax.reload();
                              break;
                          }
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

// function rejectdata(id, status, role,id_masuk) {
//     if($('#ApprovalKet'+id).val() == ''){
//         toastbs('Harap diisi keterangan reject sebelum klik tombol', 'Kesalahan', 'error');
//     }else{
//         swal({
//             title: "Konfirmasi Reject",
//             text: "Pastikan alasan sudah diberikan sebelum klik ok!",
//             icon: "warning",
//             buttons: true,
//         }).then((result) => {
//             if (result) {
//                 $.ajax({
//                     type: "POST",
//                     url: base_url('approvalmutasilogistik/rejectData'),
//                     data: {
//                         "id"  : id,
//                         "role": role,
//                         "id_masuk":id_masuk,
//                         "ket" : $('#ApprovalKet'+id).val()
//                         , "stat": "delete"
//                         , '_token': $('meta[name="csrf-token"]').attr('content')
//                     },
//                     success: function (obj) {
//                         if (obj.metadata.code === 200) {
//                             switch (status) {
//                                 case 1:
//                                     tableMain.ajax.reload();
//                                   break;
//                                 case 2:
//                                     tableMain2.ajax.reload();
//                                   break;
//                                 case 3:
//                                     tableMain3.ajax.reload();
//                                   break;
//                               }
//                             toastbs(obj.metadata.message, 'Berhasil', 'success');
//                         } else {
//                             toastbs(obj.metadata.message, 'Kesalahan', 'error');
//                         }
//                     },
//                     error: function (event, textStatus, errorThrown) {
//                         pharseError(event, errorThrown);
//                     }
//                 }); 
//             }
//         });
//     }
// }

function rejectdata(id,status, role,id_masuk) {
    swal({
        title: "Konfirmasi",
        text: "Masukkan alasan pembatalan",
        icon: "info",
        content: "input",
        buttons: true,
        dangerMode: true,
    }).then((value) => {
        if (value == '') {
            swal({
                title: "Kesalahan",
                text: "Alasan pembatalan wajib diisi!",
                icon: "error",
            }).then((value) => {
                rejectdata()
            });
        } else {
            
            if(value!==null){
                $.ajax({
                    type: "POST",
                    url: base_url('approvalmutasilogistik/rejectData'),
                    data: {
                        "id": id
                        ,"role": role
                        ,"id_masuk":id_masuk
                        , "ApprovalKet": value
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {

                        if (obj.metadata.code === 200) {
                            switch (status) {
                                case 1:
                                    tableMain.ajax.reload();
                                  break;
                                case 2:
                                    tableMain2.ajax.reload();
                                  break;
                                case 3:
                                    tableMain3.ajax.reload();
                                  break;
                              }
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                        } else {
                            toastbs(obj.metadata.message, 'Kesalahan', 'error');
                        }
                    },
                    //     if (obj.metadata.code === 200) {
                    //         tableMain.ajax.reload();
                    //         $(".btn-refresh").click();
                    //         toastbs(obj.metadata.message, 'Berhasil', 'success');
                    //         swal({
                    //             title: "Sukses",
                    //             text: "Permintaan berhasil dibatalkan!",
                    //             icon: "success",
                    //         });
                    //     } else {
                    //         toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    //     }
                    // },
                    error: function (event, textStatus, errorThrown) {
                        pharseError(event, errorThrown);
                    }
                });
            }
            
        }
    });
}