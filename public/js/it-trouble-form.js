$(function () {
    $(".btn-submit").click(function () {
        submit();
    });

    $(".btn-refresh").click(function () {
        tableMain.ajax.reload();
    });

   
  
});


function submit() {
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
            if (obj.metadata.code === 200) {
                tableMain.ajax.reload(); // Refresh tabel setelah berhasil menghapus data
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                $('#form-modal').modal("close");
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}



function previewImage(input) {
    var preview = document.getElementById('image-preview2');
    var file = input.files[0];
    var reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };

    if (file) {
         reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

function updateFaktorNama() {
    var selectedOption = document.getElementById("faktor_id").value;
    var faktorNamaInput = document.getElementById("faktor_nama");
    var selectedOptionText = document.getElementById("option-" + selectedOption).innerText;
    faktorNamaInput.value = selectedOptionText;
}






