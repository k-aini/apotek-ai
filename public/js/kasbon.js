
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true
    });

    tableMain = $('#tableMain').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "tgl_kasbon"},
            {"data": "jumlah"},
            {"data": "keperluan"},
            {"data": "pemohon"},
            {"data": "unit.nama"},
            {"data": "image"},
            {"data": "keterangan"},
            {"data": "btn"}
        ],
        order: [
            [1, "desc"],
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
            url: base_url('kasbon/tableMain'),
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
                url: base_url('kasbon/deleteData'),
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

function approveBukti(id) {
    swal({
        title: "Approval Bukti",
        text: "Data akan di approval!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('kasbon/approveBukti'),
                data: {
                    "id": id
                    , "stat": "update"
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

function tolakBukti(id) {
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
                tolakBukti()
            });
        } else {
            
            if(value!==null){
                $.ajax({
                    type: "POST",
                    url: base_url('kasbon/tolakBukti'),
                    data: {
                        "id": id
                        , "alasan_tolak": value
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableMain.ajax.reload();
                            $(".btn-refresh").click();
                            toastbs(obj.metadata.message, 'Berhasil', 'success');
                            swal({
                                title: "Sukses",
                                text: "Permintaan berhasil dibatalkan!",
                                icon: "success",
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
            
        }
    });
}




