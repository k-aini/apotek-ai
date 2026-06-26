
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refresh-rak").click(function () {
        tableMainRak.ajax.reload();
    });
    $(".btn-refresh-paket").click(function () {
        tableMainPaket.ajax.reload();
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "satuan"},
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
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('barang-satuan/tableMain'),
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

            tableMainRak = $('#tableMainRak').DataTable({
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false,
                    "targets": 1
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    {"data": "nama"},
                    {"data": "keterangan"},
                    {"data": "aktif"},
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
                        if (tableMainRak.hasOwnProperty('settings')) {
                            tableMainRak.settings()[0].jqXHR.abort();
                        }
                    },
                    url: base_url('barang-satuan/tableMainRak'),
                    method: 'POST'
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });


            $('#tableMainRak tfoot th').each(function () {
                var title = $('#tableMainRak tfoot th').eq($(this).index()).text();
                if (title !== "ID") {
                    $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                } else {
                    $(this).html('');
                }
            });
            tableMainRak.columns().every(function () {
                var that = this;
                $('input', this.footer()).on('keyup change', function (ev) {
                    //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                    that
                        .search(this.value)
                        .draw();
                    //}
                });
            });

            tableMainPaket = $('#tableMainPaket').DataTable({
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false,
                    "targets": [1, 2, 3]
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    {"data": "nama_paket"},
                    {"data": "isi_paket", "searchable": false, "orderable": false},
                    {"data": "status", "searchable": false, "orderable": false},
                    {"data": "btn", "searchable": false, "orderable": false}
                ],
                order: [
                    [0, "asc"],
                ],
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        if (tableMainPaket.hasOwnProperty('settings')) {
                            tableMainPaket.settings()[0].jqXHR.abort();
                        }
                    },
                    url: base_url('barang-satuan/tableMainPaket'),
                    method: 'POST'
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });

            $('#tableMainPaket tfoot th').each(function () {
                var title = $('#tableMainPaket tfoot th').eq($(this).index()).text();
                if (title !== "ID" && title !== "Aksi" && title !== "Isi Paket") {
                    $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                } else {
                    $(this).html('');
                }
            });
            tableMainPaket.columns().every(function () {
                var that = this;
                $('input', this.footer()).on('keyup change', function (ev) {
                    that
                        .search(this.value)
                        .draw();
                });
            });
});


function deleteData(id) {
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
                url: base_url('barang-satuan/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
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

function deleteDataRak(id) {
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
                url: base_url('barang-satuan/deleteDataRak'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-rak").click();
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

function deleteDataPaket(id) {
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
                url: base_url('barang-satuan/deleteDataPaket'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-paket").click();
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

function toggleStatusPaket(id) {
    $.ajax({
        type: "POST",
        url: base_url('barang-satuan/toggleStatusPaket'),
        data: {
            "id": id,
            '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                $(".btn-refresh-paket").click();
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