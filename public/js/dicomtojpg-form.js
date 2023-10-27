$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
});

function copydata(){
    var input = document.getElementById("onetoken");
    input.select();
    document.execCommand("copy");
    swal("Selamat!", "Text Berhasil di copy!", "success");
}

function submit() {
    $("#form_uploadata").ajaxForm({
        type: "POST",
        url: $("#form_uploadata").attr('action'),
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
        },
        error: function (event, textStatus, errorThrown) {
            enabled();
            pharseError(event, errorThrown);
        }
    });
}