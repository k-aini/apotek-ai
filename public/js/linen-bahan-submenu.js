$(function () {
 
    $(".btn-submit-bahan").click(function () {
        submitBahan();
    });

    $(".btn-refresh-detail-bahan").click(function () {
        tableDetailBahan.ajax.reload();
        tableMainBahan.ajax.reload();
    });


//table master bahan
            tableDetailBahan = $('#tableDetailBahan').DataTable({
                bProcessing: true,
                bServerSide: true,
                columnDefs: [{
                    "orderable": false, 
                    "targets": 2
                }],
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                columns: [
                    {"data": "kode_sub"},
                    {"data": "linenBahan_kode"},
                    {"data": "jenis.bahan_nama"},
                    {"data": "bahan_nama_sub"},
                    {"data": "keterangan"},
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
                        if (tableDetailBahan.hasOwnProperty('settings')) {
                            tableDetailBahan.settings()[0].jqXHR.abort();
                        }
                    },
                    url: base_url('linenJenis/tableDetailBahan'),
                    data: function (d) {
                        d.id = $("#bahan_id").val()
                    },
                    method: 'POST'
                },
                sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
                oLanguage: datatableLang
            });

            $('#tableDetailBahan tfoot th').each(function () {
                var title = $('#tableDetailBahan tfoot th').eq($(this).index()).text();
                if (title !== "ID") {
                    $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
                } else {
                    $(this).html('');
                }
            });

            tableDetailBahan.columns().every(function () {
                var that = this;
                $('input', this.footer()).on('keyup change', function (ev) {
                    //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                    that
                        .search(this.value)
                        .draw();
                    //}
                });
            });

            $('#tableDetailBahan tbody').on('click', 'button.btn-edit-detail-bahan', function () {
                var data = tableDetailBahan.row($(this).parents('tr')).data();
                $("#id").val(data.id);
                $("#bahan_nama_sub").val(data.bahan_nama_sub);
                $("#ukuran").val(data.ukuran);
                $("#keterangan").val(data.keterangan);
                if (data.aktif == 1) {
                    $("#stat").val('Aktif');
                } else {
                    $("#stat").val('Tidak Aktif');
                }
                scrollModalToTop();
            });


            $('#tableDetailBahan tbody').on('click', 'button.btn-delete-detail-bahan', function () {
                var data = tableDetailBahan.row($(this).parents('tr')).data();
                deleteDetailBahan(data.id);
            });   

});




function submitBahan() {
    $("#form_bahan").ajaxForm({
        type: "POST",
        url: $("#form_bahan").attr('action'),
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
                tableDetailBahan.ajax.reload();
                $("#id").val('');
                $("#keterangan").val('');
                $("#stat").val('Aktif');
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


function deleteDetailBahan(id) {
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
                url: base_url('linenJenis/deleteSubBahan'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        tableDetailBahan.ajax.reload();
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


function scrollModalToTop() {
    var modal = $('#form_add');
    modal.scrollTop(0);
}


