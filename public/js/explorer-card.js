$(function () {
    $(".btn-refresh").click(function () {
        window.location.reload();
    });

    $(".btn-hapus").click(function (e) {
        var postId = $(this).data('post-id');
        // console.log(postId);
        
        deleteStudy(postId);
    });

    // setTimeout(function() {
    //     window.location.reload();
    // }, 300000);
});

function importdata(){
    $.ajax({
        type: "POST",
        url: base_url('explorer/importData'),
        data: {
            "stat": "importdata", 
            '_token': $('meta[name="csrf-token"]').attr('content'),
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                window.location.reload();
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

function deleteStudy(id) {
    swal({
        title: "Konfirmasi Hapus",
        text: "Data yang dihapus, tidak dapat dikembalikan!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((result) => {
        if (result) {
            $.ajax({
                type: "POST",
                url: base_url('explorer/deleteStudy'),
                data: {
                    "id": id
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        $(".btn-refresh").click();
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

function GenerateBarcode(id, notrans, nomer){
    $.ajax({
        type: "POST",
        url: base_url('explorer/generateQR'),
        data: {
            "id": id
            ,"notrans": notrans
            ,"nomer": nomer
            ,"stat": "generate"
            , '_token': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (obj) {
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                $(".btn-refresh").click();
            } else {
                toastbs(obj.metadata.message, 'Kesalahan', 'error');
            }
        },
        error: function (event, textStatus, errorThrown) {
            pharseError(event, errorThrown);
        }
    });
}
