
$(function () {
    $(".btn-print").click(function () {}); 
    $(".btn-kirim").click(function () {
        submit();
    });
});

function submit() {
    $("#form_print").ajaxForm({
        type: "POST",
        url: $("#form_print").attr('action'),
        data: {
            "request": true
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                $('#form-modal').modal("hide");
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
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
 















    

 

