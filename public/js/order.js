
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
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
            {
                "data": "last_updated",
                render: function (data, type, row) {
                    return moment(data).format('YYYY-MM-DD');
                }
            },
            {"data": "nomortelp"},
            {"data": "namapasien"},
            {"data": "nomorruang"},
            {"data": "metodbayar"},
            {
                "data": "buktiupload",
                render: function (data, type, row) {
                    return '<img class="preview-image" src="data:image/png;base64,' + data + '" height="20"/>';
                }
            },    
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
                if (tableMain.hasOwnProperty('settings')) {
                    tableMain.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('pesanmakanan/tableMain'),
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

    $('#tableMain').on('click', 'img.preview-image', function () {
        var imageUrl = $(this).attr('src');
        $('#modal-image').attr('src', imageUrl);
        $('#form-modal-bukti-bayar').modal('show');
    });
});

function doneList(id) {
    swal({
        title: "Konfirmasi Penyelesaian Pesanan",
        text: "Data yang diselesaikan, tidak dapat dibatalkan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('pesanmakanan/doneList'),
                data: {
                    "id": id
                    , "stat": "done"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableMain.ajax.reload();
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


function showList(id) {
    $.ajax({
        type: "POST",
        url: base_url('pesanmakanan/getList'),
        data: {
            "id": id
            , "stat": "get"
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                var array = JSON.parse(obj.response.item);

                if ($.fn.DataTable.isDataTable('#tableList')) {
                    $('#tableList').DataTable().clear().destroy();
                }

                $('#tableList').DataTable({
                    "paging": true,
                    "lengthMenu": [[2, 3, 5], [2, 3, 5]],
                    "data": array,
                    "columns": [
                        { "data": "nama" },
                        {
                            "data": "price",
                            "render": function (data, type, row) {
                                return 'Rp ' + data.toLocaleString('id-ID');
                            }
                        },
                        { "data": "quantity" },
                        { "data": "noteCheck",
                            "render": function (data, type, row) {
                                return data === '' ? '-' : data;
                            }
                         },
                        {
                            "data": null,
                            "render": function (data, type, row) {
                                var totalPrice = row.price * row.quantity;
                                return 'Rp ' + totalPrice.toLocaleString('id-ID');
                            },
                        }
                    ]
                });
    
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}