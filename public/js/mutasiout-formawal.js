$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
    
    tableDetailAwal = $('#tableDetailAwal').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": false,
            "targets": 1
        }],
        lengthMenu: [[3, 5, 7, 9, 10], [3, 5, 7, 9, 10]],
        columns: [
            {"data": "mbNoMutasi"},
            {"data": "mbBrgKodeMutasi"},
            {"data": "mbBrgNama"},
            {"data": "mbTanggalMutasi"},
            {"data": "mbAsalUnitNama"},
            {"data": "mbUnitNama"},
            {"data": "btn"},
        ],
        order: [
            [0, "asc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableDetailAwal.hasOwnProperty('settings')) {
                    tableDetailAwal.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('mutasiout/tableDetailAwal'),
            data: function (d) {
                d.kdbrg = $("#mbNoMutasi").val(),
                d.unit = $("#mbUnit_hidden").val()
            },
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableDetailAwal tfoot th').each(function () {
        var title = $('#tableDetailAwal tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableDetailAwal.columns().every(function () {
        var that = this;
        $('input', this.footer()).on('keyup change', function (ev) {
            //if (ev.keyCode == 13) { //only on enter keypress (code 13)
            that
                .search(this.value)
                .draw();
            //}
        });
    });

    $("#mbBrgId").select2({
        placeholder: 'Pilih Barang',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangformutasi'),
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    $('#mbBrgId').on('select2:select', function (e) {
        $('#mbBrgId_hidden').val(e.params.data.id);
        $('#mbBrgNama').val(e.params.data.name);
        $('#mbBrgKode').val(e.params.data.kode);
        $('#mbBrgKodeMutasi').val(e.params.data.kode);
        $('#mbAsalUnit').val(e.params.data.idunit);
        $('#mbAsalUnitNama').val(e.params.data.nmunit);

        var idmutasi  = $('#mbUnit_hidden').val();
        var tgl2      = new Date();
        var bln       = tgl2.getMonth() + 1;
        var tgl3      = tgl2.getDate();
        var thn       = tgl2.getFullYear();

        document.getElementById('mbNoMutasi').value = idmutasi + '-' + bln + tgl3 + thn;
        document.getElementById('mbBrgKodeMutasi').value = e.params.data.kode + '-' + idmutasi;
    });

    $("#mbUnit").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnit'),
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
            cache: true
        },
        escapeMarkup: function (markup) {
            return markup;
        }
    });

    $('#mbUnit').on('select2:select', function (e) {
        $('#mbUnit_hidden').val(e.params.data.id);
        $('#mbUnitNama').val(e.params.data.name);
        
        $('#mbUnit').prop('disabled', true);
    });
});

function submit() {
    getMoney();
    $("#form_mutasiawal").ajaxForm({
        type: "POST",
        url: $("#form_mutasiawal").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
                if (obj.metadata.code === 200) {
                    tableDetailAwal.ajax.reload();
                    tableMain.ajax.reload();
                    $('#mbBrgId').val('').trigger('change');
                } else {
                    toastbs(obj.metadata.message, 'Kesalahan', 'error');
                }
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
        pharseError(event, errorThrown);
        }
    });
}

function deleteDataForm(id) {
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
                url: base_url('mutasiout/deleteData'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        // toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableDetailAwal.ajax.reload();
                        tableDetailOut.ajax.reload();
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