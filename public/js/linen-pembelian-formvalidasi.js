
$(function () {
    tableValidasi = $('#tableValidasi').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            { "data": "id" },
            { "data": "nama" },
            { "data": "jenis.jenis_nama" },
            { "data": "qty" },
            { "data": "satuan" },
            {
                "data": "harga",
                render: function (data, type, row) {
                    return numeral(data).format('0,0');
                },
                className: 'text-center'
            },
            {
                "data": "total_harga",
                render: function (data, type, row) {
                    return numeral(data).format('0,0');
                },
                className: 'text-center'
            },
            { "data": "checkbox" }
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableValidasi.hasOwnProperty('settings')) {
                    tableValidasi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linen-pembelian/tableValidasi'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableValidasi tfoot th').each(function () {
        var title = $('#tableValidasi tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    
    tableValidasi.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });


            tableValidasiBahan = $('#tableValidasiBahan').DataTable({
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false,
                    "targets": 1
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    { "data": "id" },
                    { "data": "nama" },
                    { "data": "bahan.bahan_nama" },
                    { "data": "qty" },
                    { "data": "satuan" },
                    {
                        "data": "harga",
                        render: function (data, type, row) {
                            return numeral(data).format('0,0');
                        },
                        className: 'text-center'
                    },
                    {
                        "data": "total_harga",
                        render: function (data, type, row) {
                            return numeral(data).format('0,0');
                        },
                        className: 'text-center'
                    },
                    { "data": "checkbox" }
                ],
                order: [
                    [0, "asc"],
                ],
                ajax: {
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        if (tableValidasiBahan.hasOwnProperty('settings')) {
                            tableValidasiBahan.settings()[0].jqXHR.abort();
                        }
                    },
                    url: base_url('linen-pembelian/tableValidasiBahan'),
                    method: 'POST'
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });

            $('#tableValidasiBahan tfoot th').each(function () {
                var title = $('#tableValidasiBahan tfoot th').eq($(this).index()).text();
                if (title !== "ID") {
                    $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                } else {
                    $(this).html('');
                }
            });

            
            tableValidasiBahan.columns().every(function () {
                var that = this;
                $('input', this.footer()).on('keyup change', function (ev) {
                    that
                        .search(this.value)
                        .draw();
                });
            });

});


function validasiData(id, id2,jenis_id,ukuran,qty) {

    swal({
        title: "Konfirmasi Validasi",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-pembelian/validasiData'),
                data: {

                    "id"        : id,
                    "id2"       : id2,
                    "jenis_id"  :jenis_id,
                    "ukuran"    :ukuran,
                    "qty"       :qty

                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableValidasi.ajax.reload();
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

function validasiDataBahan(id, id2,jenis_id,qty) {
    swal({
        title: "Konfirmasi Validasi Bahan",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-pembelian/validasiDataBahan'),
                data: {

                    "id"        : id,
                    "id2"       : id2,
                    "jenis_id"  :jenis_id,
                    "qty"       :qty

                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableValidasiBahan.ajax.reload();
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