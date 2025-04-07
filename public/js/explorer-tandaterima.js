$(function () {
    let drawing = false;
    let dataUrl = '';
    if($('#TEMP_AN').val() == ''){
        const canvas = document.getElementById('drawPlace');
        const ctx = canvas.getContext('2d');
        const clearBtn = document.getElementById('clearBtn');
        
        canvas.width = 750;
        canvas.height = 400;
    
        canvas.addEventListener('mousedown', (e) => {
            drawing = true;
            const offset = getCanvasOffset(canvas);
            ctx.moveTo(e.clientX - offset.x, e.clientY - offset.y);
        });
    
        canvas.addEventListener('mousemove', (e) => {
            if (drawing) {
                const offset = getCanvasOffset(canvas);
                ctx.lineTo(e.clientX - offset.x, e.clientY - offset.y);
                ctx.stroke();
            }
        });
    
        canvas.addEventListener('mouseup', () => {
            drawing = false;
            dataUrl = canvas.toDataURL('image/png');
        });
    
        clearBtn.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.beginPath();
        });
    }
    
    $(".btn-submit").click(function () {
        submit(dataUrl);
    });

    $(".btn-del-ttd").click(function () {
        deleteTTD();
    });
});


function submit(dataUrl) {
    $("#form_tt").ajaxForm({
        type: "POST",
        url: $("#form_tt").attr('action'),
        data: {
            "request": true,
            "ID"     : $('#ID_PACS').val(),
            "signat" : dataUrl,
        },
        beforeSend: function (result) {
            disabled();
        },
        success: function (obj) {
            enabled();
            if (obj.metadata.code === 200) {
                toastbs(obj.metadata.message, 'Berhasil', 'success');
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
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

function getCanvasOffset(canvas) {
    const rect = canvas.getBoundingClientRect();
    return {
        x: rect.left + window.scrollX,
        y: rect.top + window.scrollY
    };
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

function deleteTTD() {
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
                url: base_url('explorer/deleteTTD'),
                data: {
                    "id": $('#ID_PACS').val()
                    , "stat": "delete"
                    , '_token': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (obj) {
                    if (obj.metadata.code === 200) {
                        toastbs(obj.metadata.message, 'Berhasil', 'success');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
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