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
            {"data": "pinjKdBrgMutasi"},
            {"data": "pinjNmBarang"},
            {"data": "pinjUnitTujuanNama"},
            {"data": "pinjTanggal"},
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
                if (tableValidasi.hasOwnProperty('settings')) {
                    tableValidasi.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('formkembali/tableValidasi'),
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
});

function approvedata(id, role, idlist) {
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
                url: base_url('formkembali/approveData'),
                data: {
                    "id": id
                    ,"idlist": idlist
                    ,"role": role
                    , "stat": "approve"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        tableValidasi.ajax.reload();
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
}

function rejectdata(id, role, idlist) {
    swal({
        title: "Konfirmasi Reject",
        text: "Pastikan alasan sudah diberikan sebelum klik ok!",
        icon: "info",
        content: "input",
        buttons: true,
        dangerMode: true,
    }).then((value) => {
        if (value == '') {
            swal({
                title: "Kesalahan",
                text: "Alasan reject wajib diisi!",
                icon: "error",
            }).then((value) => {
                rejectdata()
            });
        }
        else{
            if (value!==null) {
                $.ajax({
                    type: "POST",
                    url: base_url('formkembali/rejectData'),
                    data: {
                        "id"    : id,
                        "role"  : role,
                        "ket"   : value
                        ,"idlist": idlist
                        , "stat": "reject"
                        , '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (obj) {
                        if (obj.metadata.code === 200) {
                            tableValidasi.ajax.reload();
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
        }
    });
}