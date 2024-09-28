$(function () {
    $(".btn-submit").click(function () {
        submit();
    });
  
    $('#tindak_lanjut').summernote();
});




function submit() {
    var formData = new FormData($("#form_pendukung")[0]);

    $.ajax({
        type: "POST",
        url: $("#form_pendukung").attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            disabled();
        },
        success: function (response) {
            enabled();
            if (response.metadata.code === 200) {
                toastbs(response.metadata.message, 'Berhasil', 'success');
                tableMain.ajax.reload();
                $('#form-modal').modal("hide");
            } else {
                toastbs(response.metadata.message, 'Kesalahan', 'error');
            }
            setMoney();
        },
        error: function (xhr, textStatus, errorThrown) {
            enabled();
            pharseError(xhr, errorThrown);
        }
    });
}


