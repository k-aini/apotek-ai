
$(function () {

    $('.nav-item').on('click', function () {
    });

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    $(".btn-refresh-bahan").click(function () {
        tableMainBahan.ajax.reload();
    });
    $(".btn-refresh-formula").click(function () {
        tableMainFormula.ajax.reload();
    });
    $(".btn-refresh-mesin").click(function () {
        tableMainMesin.ajax.reload();
    });
//table Jenis
    tableMain = $('#tableMain').DataTable({ 
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "kode"},
            {"data": "jenis_nama"},
            {"data": "status"}, 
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
            url: base_url('linenJenis/tableMain'),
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
//tabel Bahan
        tableMainBahan = $('#tableMainBahan').DataTable({ 
            bProcessing: true,
            bServerSide: true,
            columnDefs: [{
                "orderable": false,
                "targets": 2
            }],
            lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
            columns: [
                {"data": "kode"},
                {"data": "bahan_nama"},
                {"data": "status"}, 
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
                    if (tableMainBahan.hasOwnProperty('settings')) {
                        tableMainBahan.settings()[0].jqXHR.abort();
                    }
                },
                url: base_url('linenJenis/tableMainBahan'),
                method: 'POST'
            },
            sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
            oLanguage: datatableLang
        });

        $('#tableMainBahan tfoot th').each(function () {
            var title = $('#tableMainBahan tfoot th').eq($(this).index()).text();
            if (title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });
        tableMainBahan.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                    .search(this.value)
                    .draw();
                //}
            });
        });
//table formula
    tableMainFormula = $('#tableMainFormula').DataTable({ 
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "kode"},
            {"data": "formula_nama"},
            {"data": "status"}, 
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
                if (tableMainFormula.hasOwnProperty('settings')) {
                    tableMainFormula.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linenJenis/tableMainFormula'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableMainFormula tfoot th').each(function () {
        var title = $('#tableMain tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableMainFormula.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });
//table mesin
            tableMainMesin = $('#tableMainMesin').DataTable({ 
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false,
                    "targets": 2
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    {"data": "mesin_kode"},
                    {"data": "mesin_nama"},
                    {"data": "status"}, 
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
                        if (tableMainMesin.hasOwnProperty('settings')) {
                            tableMainMesin.settings()[0].jqXHR.abort();
                        }
                    },
                    url: base_url('linenJenis/tableMainMesin'),
                    method: 'POST'
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });

            $('#tableMainMesin tfoot th').each(function () {
                var title = $('#tableMainMesin tfoot th').eq($(this).index()).text();
                if (title !== "ID") {
                    $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                } else {
                    $(this).html('');
                }
            });
            tableMainMesin.columns().every(function () {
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


function nonaktifData(id) {
    swal({
        title: "Konfirmasi Non Aktif",
        text: "Data yang dinonaktifkan, tidak dapat melakukan Transaksi!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/nonaktifData'),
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

function aktifkanData(id) {
    swal({
        title: "Konfirmasi Aktif",
        text: "Data Akan Di aktifkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/aktifkanData'),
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

function nonaktifDataBahan(id) {
    swal({
        title: "Konfirmasi Non Aktif",
        text: "Data yang dinonaktifkan, tidak dapat melakukan Transaksi!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/nonaktifDataBahan'),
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

function aktifkanDataBahan(id) {
    swal({
        title: "Konfirmasi Aktif",
        text: "Data Akan Di aktifkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/aktifkanDataBahan'),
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

function nonaktifDataFormula(id) {
    swal({
        title: "Konfirmasi Non Aktif",
        text: "Data yang dinonaktifkan, tidak dapat melakukan Transaksi!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/nonaktifDataFormula'),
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

function aktifkanDataFormula(id) {
    swal({
        title: "Konfirmasi Aktif",
        text: "Data Akan Di aktifkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/aktifkanDataFormula'),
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

function nonaktifDataMesin(id) {
    swal({
        title: "Konfirmasi Non Aktif",
        text: "Data yang dinonaktifkan, tidak dapat melakukan Transaksi!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/nonaktifDataMesin'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-mesin").click();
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

function aktifkanDataMesin(id) {
    swal({
        title: "Konfirmasi Aktif",
        text: "Data Akan Di aktifkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linenJenis/aktifkanDataMesin'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-mesin").click();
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