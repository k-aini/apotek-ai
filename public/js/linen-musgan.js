
$(function () {
    $(".btn-refresh").click(function () {
      
        tableMain.ajax.reload();
    });

    $(".btn-refresh-penggantian").click(function () {
      
        tablePenggantian.ajax.reload();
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
            {"data": "tgl_berita"},
            {"data": "noberita"},
            {"data": "koor_linen"},
            {"data": "pj_unit"},
            {"data": "manager"},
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
            url: base_url('linen-musgan/tableMain'),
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


                    tablePenggantian = $('#tablePenggantian').DataTable({
                        bProcessing: true,
                        bServerSide: true,
                        columnDefs: [{
                            "orderable": false,
                            "targets": 1
                        }],
                        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                        columns: [
                            {"data": "tgl_berita"},
                            {"data": "noberita"},
                            {"data": "koor_linen"},
                            {"data": "pj_unit"},
                            {"data": "manager"},
                            {"data": "status"},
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
                                if (tablePenggantian.hasOwnProperty('settings')) {
                                    tablePenggantian.settings()[0].jqXHR.abort();
                                }
                            },
                            url: base_url('linen-musgan/tablePenggantian'),
                            method: 'POST'
                        },
                        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                        oLanguage: datatableLang
                    });


                    $('#tablePenggantian tfoot th').each(function () {
                        var title = $('#tablePenggantian tfoot th').eq($(this).index()).text();
                        if (title !== "ID") {
                            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                        } else {
                            $(this).html('');
                        }
                    });
                    tablePenggantian.columns().every(function () {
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

function previewImage(input) {
    var preview = document.getElementById('image-preview1');
    var file = input.files[0];
    var reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };

    if (file) {
         reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}


function clickedit(event){
    var title = event.target.getAttribute('data-title');
    var postId = event.target.getAttribute('data-post-id');
    var actionUrl = event.target.getAttribute('data-action-url');
    var target = event.target.getAttribute('data-bs-target');

    $('#form-modal').modal('show');
}

function deleteData(id,id2,qty,input_id) {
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
                url: base_url('linen-musgan/deleteData'),
                data: {
                    "id": id,
                    "id2":id2,
                    "qty":qty,
                    "input_id":input_id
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
        text: "Data yang divalidasi, tidak dapat diedit lagi!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-musgan/validasiData'),
                data: {
                    "id": id
                    , "stat": "info"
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

function validasiDataPenggantian(id) {
    swal({
        title: "Konfirmasi Validasi Unit",
        text: "Data yang divalidasi, tidak dapat diedit lagi!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-musgan/validasiDataPenggantian'),
                data: {
                    "id": id
                    , "stat": "info"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-penggantian").click();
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
function validasiDataPenggantianLinen(id) {
    swal({
        title: "Konfirmasi Validasi Linen",
        text: "Data yang divalidasi, tidak dapat diedit lagi!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-musgan/validasiDataPenggantianLinen'),
                data: {
                    "id": id
                    , "stat": "info"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-penggantian").click();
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
function validasiDataPenggantianSpi(id) {
    swal({
        title: "Konfirmasi Validasi SPI",
        text: "Data yang divalidasi, tidak dapat diedit lagi!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-musgan/validasiDataPenggantianSpi'),
                data: {
                    "id": id
                    , "stat": "info"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-penggantian").click();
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

function validasiDataPenggantianKeu(id) {
    swal({
        title: "Konfirmasi Validasi KEUANGAN",
        text: "Data yang divalidasi, tidak dapat diedit lagi!",
        icon: "info",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('linen-musgan/validasiDataPenggantianKeu'),
                data: {
                    "id": id
                    , "stat": "info"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh-penggantian").click();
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



