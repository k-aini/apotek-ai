 $(function () {
    $(".btn-submit").click(function () {
        submit();
    });



    $("#unit_id").select2({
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

    $('#unit_id').on('select2:select', function (e) {
        $('#').val(e.params.data.unit);
    });

})  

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
                $("#id").val('');
                $("#sosial_nama").val('');
                $('#form-modal').modal("hide");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            setMoney();
            pharseError(event, errorThrown);
        }
    });
}



