$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    



    $(".btn-refresh-detail").click(function () {
        tableDetailTindakan.ajax.reload();
        tableMain.ajax.reload();
    });

    $("#jenis_id").select2({
        placeholder: 'Masukkan Nama Jenis',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getPpiJenis'),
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        },
    });

    $("#jenis_sub_id").select2({
        placeholder: 'Masukkan Nama Sub Spesialis',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getPpiJenisSub'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    jenis_id: $('#jenis_id').val(),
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
            cache: true,
        },
        escapeMarkup: function (markup) {
            return markup;
        },
    });

    if (jenis_id) {
        getJenis(jenis_id);
    }

    if (jenis_sub_id) {
        getJenisSub(jenis_sub_id)
    }
    
    cekJenis();

    $('#jenis_sub_id').on('select2:select', function (e) {
        $('#tindakan_nama_sub').val(e.params.data.nama );    
    });

    tableDetailTindakan = $('#tableDetailTindakan').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false, 
            "targets": 2
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"},
            {"data": "jenis.nama"},
            {"data": "tindakan_nama_sub"},    
            {"data": "keterangan"},
            {"data": "status"},
            {"data": "btn"}
        ],  
        order: [
            [1, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDetailTindakan.hasOwnProperty('settings')) {
                    tableDetailTindakan.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('ppi_master/tableDetailTindakan'),
            data: function (d) {
                d.id = $("#tindakan_id").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });

    $('#tableDetailTindakan tfoot th').each(function () {
        var title = $('#tableDetailTindakan tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });

    tableDetailTindakan.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $('#tableDetailTindakan tbody').on('click', 'button.btn-edit-detail', function () {
        var data = tableDetailTindakan.row($(this).parents('tr')).data();
        $("#id").val(data.id);
        $("#jenis_nama_sub").val(data.jenis_nama_sub);
        $("#ukuran").val(data.ukuran);
        $("#keterangan").val(data.keterangan);
        if (data.aktif == 1) {
            $("#stat").val('Aktif');
        } else {
            $("#stat").val('Tidak Aktif');
        }
        scrollModalToTop();
    });


    $('#tableDetailTindakan tbody').on('click', 'button.btn-delete-detail', function () {
        var data = tableDetailTindakan.row($(this).parents('tr')).data();
        deleteDetail(data.id);
    });

    
   

});

function cekJenis() {
    
        if (jenis_id) {
            getJenis(jenis_id);
        } else {
            getJenis(1);
        }

        if (jenis_sub_id) {
            getJenisSub(jenis_sub_id)
        } else {
            getJenisSub(201)
        }

        $('.jenis').show('fast');
    
}

function getJenis(id) {
    if (id) {
        var jenis_id = $('#jenis_id');
        $.ajax({
            url: base_url('reference/getPpiJenis'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                jenis_id.append(option).trigger('change');
            });
            jenis_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}

function getJenisSub(id) {
    if (id) {
        var jenis_sub_id = $('#jenis_sub_id');
        $.ajax({
            url: base_url('reference/getPpiJenisSub'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: id
            },
            beforeSend: function () {

            },
        }).then(function (data) {

            // create the option and append to Select2
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                jenis_sub_id.append(option).trigger('change');
            });

            // manually trigger the `select2:select` event
            jenis_sub_id.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}


function submit() {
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
                tableDetailTindakan.ajax.reload();
                $("#id").val('');
                $("#jenis_nama_sub").val('');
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





function deleteDetail(id) {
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
                url: base_url('ppi_master/deleteSubTindakan'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        tableDetail.ajax.reload();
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


