$(function () {
    $(".btn-submit").click(function () {
        submit();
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
                swal({
                    title: "Berhasil",
                    text: obj.metadata.message,
                    icon: "success",
                });
                tableMain.ajax.reload();
                resetForm();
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

function validasiData(id) {
    swal({
        title: "Konfirmasi Validasi",
        // text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('mutasiout/validasiData'),
                data: {
                    "id": id
                    , "stat": "validate"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function (result) {
                    disabled();
                },
                success: function (obj) {
                    enabled();
                    if (obj.metadata.code === 200) {
                        $(".btn-refresh").click();
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        tableValidasi.ajax.reload();
                    } else {
                        toastbs(obj.metadata.message, 'Kesalahan', 'error');
                    }
                },
                error: function (event, textStatus, errorThrown) {
                    pharseError(event, errorThrown);
                }
            });
        }
    });
}

function addharga(val) {
    var unit = $('#unit').val();
    var tgl2 = new Date();
    var bln = tgl2.getMonth() + 1;
    var tgl3 = tgl2.getDate();
    var thn = tgl2.getFullYear();

    var noPermintaan = unit + bln + tgl3 + thn + val;
    document.getElementById('noPermintaan').value = noPermintaan;
}


