
$(function () {
    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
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
            {"data": "no_history"},
            {"data": "jenis_cuci"},
            { 
                "data": "jenis_sub.jenis_nama_sub",
                "render": function(data, type, row) {
                    return data; 
                }
            },
            // {"data": "jenisSub.jenis_nama_sub"},
            {"data": "jenis_sub.ukuran",
                "render": function(data, type, row) {
                    return data; 
                }
            },
            {"data": "qty"},
            {"data": "tgl_serah"}, 
            {"data": "unit_asal.nama",
            "render": function(data, type, row) {
                return data; 
                }
            },
            {"data": "unit_tujuan.nama",
                "render": function(data, type, row) {
                    return data; 
                }
            }, 
            {"data": "ket"},
           {"data": "keterangan"},
           {"data": "pic"},
            {"data": "btn"},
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
            url: base_url('linen-mutasi/tableMain'),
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

// function clickedit(event){
//     var title = event.target.getAttribute('data-title');
//     var postId = event.target.getAttribute('data-post-id');
//     var jenisSubId = event.target.getAttribute('data-jenis-sub-id');
//     var unitAsalId = event.target.getAttribute('data-unit-asal-id');
//     var actionUrl = event.target.getAttribute('data-action-url');
//     var target = event.target.getAttribute('data-bs-target');
//     $('#jenis_sub_id').val(jenisSubId);
//     $('#unit_asal_id').val(unitAsalId);

//     $('#form-modal').modal('show');
// }

function clickedit(event) {
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var jenisSubId = event.target.getAttribute('data-jenis-sub-id');
    var unitAsalId = event.target.getAttribute('data-unit-asal-id');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');

}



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
                url: base_url('linen-mutasi/deleteData'),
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

function validasiData(id) {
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
                url: base_url('linen-mutasi/validasiData'),
                data: {
                    "id": id
                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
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