$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $(".no_transaksi").select2({
        placeholder: 'Pilih Nomor Transaksi Billing',
        allowClear: true,
        dropdownParent: $("#form-modal"),
        width: '100%',
        ajax: {
            url: base_url('reference/getDataPermintaan'),
            type: 'GET',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                var query = {
                    q: params.term,
                    page: params.page || 1,
                    limit: 10,
                    ID: $('#NORM').val(),
                    tgl: $('#TGL_STUD').val(),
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

    $('.no_transaksi').on('select2:select', function (e) {
        // console.log(e.params.data);
        $('#TRANS').val(e.params.data.notrans);
        $('#KD_PRODUK').val(e.params.data.kdbilling);
        $('#PRODUKN').val(e.params.data.kdbillingn);
    });
});


function submit() {
    $("#form_kirim").ajaxForm({
        type: "POST",
        url: $("#form_kirim").attr('action'),
        data: {
            "request": true,
            "TRANS"  : $('#TRANS').val()
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                $('#form-modal').modal("hide");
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