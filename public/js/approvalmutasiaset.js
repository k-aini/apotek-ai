
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
        tableMain2.ajax.reload();
        tableMain3.ajax.reload();
    });

    $(".btn-allapprove-mutout").click(function () {
        var table = $('#tableMain').DataTable();
        var data = table.rows().data().toArray(); 

        var arrId = [];

        data.forEach(function(rowData) {
             var id = rowData['mbId'];
             arrId.push(id);
        });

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
                    url: base_url('approvalmutasiaset/approveoutall'),
                    data: {
                        "id": arrId
                        , "stat": "approveall"
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableMain.ajax.reload();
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
    });

    $(".btn-allapprove-location").click(function () {
        $.ajax({
            type: "GET",
            url: base_url('approvalmutasiaset/getalldata'),
            data: {
                "stat": "get"
                , '_token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (obj) {
                if (obj.metadata.code === 200) {
                    var arrId = [];  
                    obj.response.forEach(function(rowData) {
                        var id = rowData.lbId;
                        arrId.push(id);
                    });
            
                    console.log(arrId);
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
            },
            error: function (event, textStatus, errorThrown) {
                pharseError(event, errorThrown);
            }
        });

        // swal({
        //     title: "Konfirmasi Approved",
        //     text: "Pastikan data sudah sesuai sebelum approve!",
        //     icon: "warning",
        //     buttons: true,
        //     dangerMode: true,
        // }).then((result) => {
        //     if (result) {
        //         $.ajax({
        //             type: "POST",
        //             url: base_url('approvalmutasiaset/approvelocateall'),
        //             data: {
        //                 "id": arrId
        //                 , "stat": "approveall"
        //                 , '_token': $('meta[name="csrf-token"]').attr('content')
        //             },
        //             success: function (obj) {
        //                 if (obj.metadata.code === 200) {
        //                     tableMain3.ajax.reload();
        //                     toastbs(obj.metadata.message, 'Berhasil', 'success');
        //                 } else {
        //                     toastbs(obj.metadata.message, 'Kesalahan', 'error');
        //                 }
        //             },
        //             error: function (event, textStatus, errorThrown) {
        //                 pharseError(event, errorThrown);
        //             }
        //         });
        //     }
        // });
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
            {"data": "mbNoMutasi"},
            {"data": "mbBrgKodeMutasi"},
            {"data": "mbBrgNama"},
            {"data": "mbTanggalMutasi"},
            {"data": "mbAsalUnitNama"},
            {"data": "mbUnitNama"},
            {"data": "valueket"},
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
            url: base_url('approvalmutasiaset/tableMain'),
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
            {"data": "mbNoMutasi"},
            {"data": "mbBrgKodeMutasi"},
            {"data": "mbBrgNama"},
            {"data": "mbTanggalMutasi"},
            {"data": "mbAsalUnitNama"},
            {"data": "mbUnitNama"},
            {"data": "valueket"},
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
            url: base_url('approvalmutasiaset/tableMain2'),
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
            {"data": "lbBrgKodeMutasi"},
            {"data": "lbBrgNama"},
            {"data": "lbUnitNama"},
            {"data": "lbRuanganTempNama"},
            {"data": "valueket"},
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
            url: base_url('approvalmutasiaset/tableMain3'),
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


function approvedata(id, status, role) {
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
                url: base_url('approvalmutasiaset/approveData'),
                data: {
                    "id": id,
                    "role": role,
                    "status": status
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

function rejectdata(id, status, role) {
    if($('#valueket'+id).val() == ''){
        toastbs('Harap diisi keterangan reject sebelum klik tombol', 'Kesalahan', 'error');
    }else{
        swal({
            title: "Konfirmasi Reject",
            text: "Pastikan alasan sudah diberikan sebelum klik ok!",
            icon: "warning",
            buttons: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('approvalmutasiaset/rejectData'),
                    data: {
                        "id"  : id,
                        "role": role,
                        "status": status,
                        "ket" : $('#valueket'+id).val()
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
}