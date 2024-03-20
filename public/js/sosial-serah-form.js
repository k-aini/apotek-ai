 $(function () {
    $(".btn-submit").click(function () {
        submit();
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

function toggleFields(select) {
    var sumberDana = select.value;
    var sosialIdContainer = document.getElementById("sosial_id_container");
    var jumlahContainer = document.getElementById("jumlah_container");
    var nilaiContainer = document.getElementById("nilai_container");
    
    // Jika sumber_dana dipilih adalah "KAS", sembunyikan sosial_id dan tampilkan jumlah
    if (sumberDana === "KAS") {
        sosialIdContainer.style.display = "none";
        jumlahContainer.style.display = "block";
        nilaiContainer.style.display = "none";
    } 
    // Jika sumber_dana dipilih adalah "SOSIAL", sembunyikan jumlah dan tampilkan sosial_id
    else if (sumberDana === "SOSIAL") {
        sosialIdContainer.style.display = "block";
        nilaiContainer.style.display = "block";
        jumlahContainer.style.display = "none";
        
    }
}

// Panggil fungsi toggleFields saat halaman dimuat
window.onload = function() {
    toggleFields(document.getElementById("sumber_dana"));
};

function previewImage(input) {
    var preview = document.getElementById('image-preview1');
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



