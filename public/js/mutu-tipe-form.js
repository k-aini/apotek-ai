$(function () {
    $(".btn-submit-tipe").click(function () {
        submitTipe();
    });
});


function submitTipe() {
    $("#form_tipe").ajaxForm({
        type: "POST",
        url: $("#form_tipe").attr('action'),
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
                tableMainTipe.ajax.reload();
                $('#form-tipe').modal("hide");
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
