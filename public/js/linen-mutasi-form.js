$(function () {
    var excludeUnitId = $('#unit_id').val();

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
        $('#nama').val(e.params.data.nama);
        $('#jenis_id').val(e.params.data.jenis_id);
        $('#jenis_sub_id1').val(e.params.data.jenis_sub_id);
        $('#ukuran').val(e.params.data.ukuran);
        $('#stock').val(e.params.data.qty);
        getJeniSubId(e.params.data.id, $('#unit_asal').val());
    });

    $("#unit_tujuan_id").select2({
        placeholder: 'Pilih Unit',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getUnitLinen'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    exclude_unit_id: excludeUnitId  
                };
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
    });

    if (jenis_sub_id && unit_asal) {
        getJeniSubId(jenis_sub_id, unit_asal);
    }
    if (unit_id) {
        getUnitId(unit_id);
    }
});

function getJeniSubId(jenis_sub_id, unit_asal) {
    if (jenis_sub_id && unit_asal) {
        var jenis_sub_id_el = $('#jenis_sub_id');
        $.ajax({
            url: base_url('reference/getLinenJenisStock'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                jenis_sub_id: jenis_sub_id,
                unit_id: unit_asal
            },
            beforeSend: function () {
                // Optional: Actions before sending AJAX request
            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                jenis_sub_id_el.append(option).trigger('change');
            });

            jenis_sub_id_el.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
            if (data.results.length > 0) {
                $("#stock").val(data.results[0].qty);
            }
        });
    }
}

function getUnitId(unit_id) {
    if (unit_id) {
        var unit_tujuan_id_el = $('#unit_tujuan_id');
        $.ajax({
            url: base_url('reference/getUnitLinen'),
            type: 'GET',
            dataType: 'json',
            delay: 250,
            data: {
                id: unit_id
            },
            beforeSend: function () {
                // Lakukan sesuatu sebelum permintaan AJAX dikirim
            },
        }).then(function (data) {
            $.each(data.results, function (i, val) {
                var option = new Option(val.text, val.id, true, true);
                unit_tujuan_id_el.append(option).trigger('change');
            });

            unit_tujuan_id_el.trigger({
                type: 'change.select2',
                params: {
                    data: data
                }
            });
        });
    }
}


// function getJeniSubId(id,unit_asal) {
//     if (jenis_sub_id && unit_id) {
//         var jenis_sub_id = $('#jenis_sub_id');
//         $.ajax({
//             url: base_url('reference/getLinenJenisStock'),
//             type: 'GET',
//             dataType: 'json',
//             delay: 250,
//             data: {
//                 jenis_sub_id: jenis_sub_id,
//                 unit_id: unit_asal
//             },
//             beforeSend: function () {

//             },
//         }).then(function (data) {

//             $.each(data.results, function (i, val) {
//                 var option = new Option(val.text, val.id, true, true);
//                 jenis_sub_id.append(option).trigger('change');
//             });

//             jenis_sub_id.trigger({
//                 type: 'change.select2',
//                 params: {
//                     data: data
//                 }
//             });
//         });
//     }
// }



function getUnitId(id) {
    if (id) {
        var unit_id = $('#unit_tujuan_id');
        $.ajax({
            url: base_url('reference/getUnit'),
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
                unit_id.append(option).trigger('change');
            });

            unit_id.trigger({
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





