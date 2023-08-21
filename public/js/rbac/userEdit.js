$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $(".btn-submitPassword").click(function () {
        submitPassword();
    });

    
});



function submit() {
    $("#form_edit").ajaxForm({
        type: "POST",
        url: $("#form_edit").attr('action'),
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

function submitPassword() {
    $("#form_pass").ajaxForm({
        type: "POST",
        url: $("#form_pass").attr('action'),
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

function togglePasswordVisibility(inputId) {
    var passwordInput = document.getElementById(inputId);
    var eyeIcon = document.getElementById("eye-icon-" + inputId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("icofont-eye");
        eyeIcon.classList.add("icofont-eye-blocked");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("icofont-eye-blocked");
        eyeIcon.classList.add("icofont-eye");
    }
}
