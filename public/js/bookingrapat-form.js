$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $("#jenis_rapat").select2({
        placeholder: 'Pilih Jenis Rapat',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getJenisRapat/'),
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

    $('#jenis_rapat').on('select2:select', function (e) {
        $('#id_jenis_rapat').val(e.params.data.id);
    });    

    $("#nama_ruangan").select2({
        placeholder: 'Pilih Jenis Rapat',
        dropdownParent: $("#form-modal"),
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getRuangan/'),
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

    $('#nama_ruangan').on('select2:select', function (e) {
        $('#id_ruangan').val(e.params.data.id);
    });    

});

if($('#editdata').val() == 1){
    SetAutoSelect2("reference/getJenisaset/", $('#brgJenis_hidden').val(), "brgJenis");
    SetAutoSelect2("reference/getUnit/", $('#brgUnit_hidden').val(), "brgUnit");
    SetAutoSelect2("reference/getSupplier/", $('#brgSupp_hidden').val(), "brgSupp");
}




function submit() {
    getMoney();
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