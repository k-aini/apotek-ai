 $(function () {
    $(".btn-submit").click(function () {
        submitpeserta();
    });

    $(".btn-refresh-detail").click(function () {
        // tableDetail.ajax.reload();
        tableUnitPeserta.ajax.reload();
        tableMain.ajax.reload();
    });

    $(".btn-delete-all").click(function () {
        swal({
            title: "Konfirmasi Hapus",
            text: "Data yang dihapus, tidak dapat dikembalikan!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((result) => {
            if (result) {
                $.ajax({
                    type: "POST",
                    url: base_url('bookingrapat/deleteAllPeserta'),
                    data: {
                        "booking_id": $('#booking_id').val()
                        , "stat": "delete"
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            $(".btn-refresh").click();
                            // tableDetail.ajax.reload();
                            tableUnitPeserta.ajax.reload();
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

    $("#unit_rapat").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    $('#unit_rapat').on('select2:select', function (e) {
        $.ajax({
            type: "GET",
            url: base_url('bookingrapat/getPeserta'),
            data: ({
                "booking_id": $('#booking_id').val(),
                "tipe1": '',
                "unit" : e.params.data.id,
            }),
            dataType: "json",
            success: function(data) {
                if (data.metadata.code === 200) {
                    toastbs(data.metadata.message, 'Berhasil', 'success');
                    // tableDetail.ajax.reload();
                    tableUnitPeserta.ajax.reload();
                } else {
                    toastbs(data.metadata.message, 'Kesalahan', 'error');
                }
            }
        });
    });

    $("#peserta_rapat").select2({
        placeholder: 'Pilih User',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUser'),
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    // tableDetail = $('#tableDetail').DataTable({
    //     bProcessing: true,
    //     bServerSide: true,
    //     columnDefs: [{
    //         "orderable": false,
    //         "targets": 2
    //     }],
    //     lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
    //     columns: [
    //         {"data": "id_user"},
    //         {"data": "nama"},
    //         {"data": "unit_name"},
    //         {"data": "btn"}
    //     ],
    //     order: [
    //         [0, "asc"],
    //     ],
    //     ajax: {
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         },
    //         beforeSend: function () {
    //             if (tableDetail.hasOwnProperty('settings')) {
    //                 tableDetail.settings()[0].jqXHR.abort();
    //             }
    //         },
    //         url: base_url('bookingrapat/tableDetail'),
    //         data: function (d) {
    //             d.booking_id = $("#booking_id").val()
    //         },
    //         method: 'POST'
    //     },
    //     sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
    //     oLanguage: datatableLang
    // });

    // $('#tableDetail tfoot th').each(function () {
    //     var title = $('#tableDetail tfoot th').eq($(this).index()).text();
    //     if (title !== "ID") {
    //         $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
    //     } else {
    //         $(this).html('');
    //     }
    // });

    // tableDetail.columns().every(function () {
    //     var that = this;
    //     $('input', this.footer()).on('keyup change', function (ev) {
    //         //if (ev.keyCode == 13) { //only on enter keypress (code 13)
    //         that
    //             .search(this.value)
    //             .draw();
    //         //}
    //     });
    // });

    // $('#tableDetail tbody').on('click', 'button.btn-edit-detail', function () {
    //     var data = tableDetail.row($(this).parents('tr')).data();
    //     $("#id").val(data.id);
    //     $("#kode").val(data.kode);
    //     $("#nama").val(data.nama);
    //     $("#stat").val(data.stat);
    // });

    // $('#tableDetail tbody').on('click', 'button.btn-delete-detail', function () {
    //     var data = tableDetail.row($(this).parents('tr')).data();
    //     deleteDetail(data.id);
    // });

    tableUnitPeserta = $('#tableUnitPeserta').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2,
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id_unit"},
            {"data": "unit_name"},
            {"data": "btn"}
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableUnitPeserta.hasOwnProperty('settings')) {
                    tableUnitPeserta.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('bookingrapat/tableUnitPeserta'),
            data: function (d) {
                d.booking_id = $("#booking_id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });
    
    $('#tableUnitPeserta tfoot th').each(function () {
        var title = $('#tableUnitPeserta tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    
    tableUnitPeserta.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            that.search(this.value).draw();
        });
    });
    
    $('#tableUnitPeserta tbody').on('click', 'button.btn-delete-unit', function () {
        var data = tableUnitPeserta.row($(this).parents('tr')).data();
        deleteUnitPeserta(data);
    });
});

function tipepeserta(val){
    if (val == 1) {
        var tipe1 = "Struktural";

        $('#unit_rapat').prop("disabled", true);
        $('#peserta_rapat').prop("disabled", true);

        // document.getElementById('pihakluarnama').style.display = 'none';
        // document.getElementById('pihakluarno').style.display = 'none';

        $.ajax({
            type: "GET",
            url: base_url('bookingrapat/getPeserta'),
            data: ({
                "booking_id": $('#booking_id').val(),
                "tipe1": tipe1,
                "unit" : 0,
            }),
            dataType: "json",
            success: function(data) {
                console.log(data);
                if (data.metadata.code === 200) {
                    toastbs(data.metadata.message, 'Berhasil', 'success');
                    // tableDetail.ajax.reload();
                    tableUnitPeserta.ajax.reload();
                } else {
                    toastbs(data.metadata.message, 'Kesalahan', 'error');
                }
            }
          });
    } else {
        $('#unit_rapat').prop("disabled", false);
        $('#peserta_rapat').prop("disabled", false);

        document.getElementById('pihakluarnama').style.display = 'none';
        document.getElementById('pihakluarno').style.display = 'none';
    }
    // else if(val == 2){
    //     var tipe1 = "Struktural";

    //     $('#unit_rapat').prop("disabled", false);
    //     $('#peserta_rapat').prop("disabled", true);

    //     document.getElementById('pihakluarnama').style.display = 'none';
    //     document.getElementById('pihakluarno').style.display = 'none';

    //     $.ajax({
    //         type: "GET",
    //         url: base_url('bookingrapat/getPeserta'),
    //         data: ({
    //             "booking_id": $('#booking_id').val(),
    //             "tipe1": tipe1,
    //         }),
    //         dataType: "json",
    //         success: function(data) {
    //             console.log(data);
    //             if (data.metadata.code === 200) {
    //                 toastbs(data.metadata.message, 'Berhasil', 'success');
    //                 tableDetail.ajax.reload();
    //             } else {
    //                 toastbs(data.metadata.message, 'Kesalahan', 'error');
    //             }
    //         }
    //       });
    // }
    // else if(val == 4){
    //     var tipe1 = "LUAR";

    //     $('#unit_rapat').prop("disabled", true);
    //     $('#peserta_rapat').prop("disabled", true);

    //     document.getElementById('pihakluarnama').style.display = '';
    //     document.getElementById('pihakluarno').style.display = '';
    // }
}

function submitpeserta() {
    $("#form_add").ajaxForm({
        type: "POST",
        url: $("#form_add").attr('action'),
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
                // tableDetail.ajax.reload();
                tableUnitPeserta.ajax.reload();
                $("#id").val('');
                $("#jenis_rapat").val('');
                $("#nama").val('');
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

// function deleteDetail(id) {
//     swal({
//         title: "Konfirmasi Hapus",
//         text: "Data yang dihapus, tidak dapat dikembalikan!",
//         icon: "warning",
//         buttons: true,
//         dangerMode: true,
//     }).then((result) => {
//         if (result) {
//             $.ajax({
//                 type: "POST",
//                 url: base_url('bookingrapat/deletePeserta'),
//                 data: {
//                     "id": id
//                     , "stat": "delete"
//                     , '_token': $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (obj) {
//                     if (obj.metadata.code === 200) {
//                         toastbs(obj.metadata.message, 'Berhasil', 'success');
//                         $(".btn-refresh").click();
//                         tableDetail.ajax.reload();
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

function deleteUnitPeserta(data) {
    swal({
        title: "Konfirmasi Hapus",
        text: (data.id_unit ? "Unit " + data.unit_name : data.unit_name) + " akan dihapus dari daftar peserta!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('bookingrapat/deleteUnitPeserta'),
                data: {
                    "id_unit": data.id_unit ?? '-1',
                    "id_booking": $('#booking_id').val(),
                    "stat": "delete",
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        $(".btn-refresh").click();
                        tableUnitPeserta.ajax.reload();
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