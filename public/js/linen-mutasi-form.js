$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#jenis_sub_id").select2({
        placeholder: 'Masukkan Nomor/Nama Barang',
        allowClear: true,
        width: 'resolve',
        dropdownParent: $('#form-modal'),
        ajax: {
            url: base_url('reference/getLinenJenisStock'),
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
        templateSelection: formatSelection
    });

    $('#jenis_sub_id').on('select2:select', function (e) {
        $('#nama').val(e.params.data.nama );
        $('#jenis_id').val(e.params.data.jenis_id);
        $('#jenis_sub_id1').val(e.params.data.jenis_sub_id);
        $('#ukuran').val(e.params.data.ukuran);
        $('#stock').val(e.params.data.qty);
        
    });

    $("#unit_tujuan_id").select2({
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

    $('#unit_tujuan_id').on('select2:select', function (e) {
        $('#unit_tujuan_id1').val(e.params.data.id);
        $('#unit_nama').val(e.params.data.name);
        getJeniSubId(data.jenis_sub_id);
        
        //$('#mbUnit').prop('disabled', true);
    });

    tableListBarang = $('#tableListBarang').DataTable({
        bProcessing: true,
        bServerSide: true,
        columnDefs: [{
            "orderable": true,
            "targets": 1
        }],
        lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
        columns: [
            {"data": "id"}, 
            { 
                "data": "jenis_sub.jenis_nama_sub",
                "render": function(data, type, row) {
                    return data; 
                }
            },
            {"data": "ukuran"},
            {"data": "qty"},
            {"data": "unit.nama"},
            
        ],
        order: [
            [0, "desc"],
        ],
        ajax: {
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                if (tableListBarang.hasOwnProperty('settings')) {
                    tableListBarang.settings()[0].jqXHR.abort();
                }
            },
            url: base_url('linen-mutasi/tableStock'),
            method: 'POST'
        },
        sDom: "<'row'<'col-sm-6 mb-0' l ><'col-sm-6 mb-0 text-end'>> t <'row'<'col-sm-6 mb-0' i><'col-sm-6 mb-0 text-end' p>> ",
        oLanguage: datatableLang
    });


    $('#tableListBarang tfoot th').each(function () {
        var title = $('#tableListBarang tfoot th').eq($(this).index()).text();
        if (title !== "ID") {
            $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
        } else {
            $(this).html('');
        }
    });
    tableListBarang.columns().every(function () {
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

function getJeniSubId(id) {
    if (id) {
        var jenis_sub_id = $('#jenis_sub_id');
        $.ajax({
            url: base_url('reference/getLinenJenisStock'),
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
                jenis_sub_id.append(option).trigger('change');
            });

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
    getMoney();
    $("#form_mutasiout").ajaxForm({
        type: "POST",
        url: $("#form_mutasiout").attr('action'),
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
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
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
                url: base_url('mutasiout/validasiData'),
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





