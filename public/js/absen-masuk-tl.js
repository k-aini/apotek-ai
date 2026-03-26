let tipe_peserta = 0;
let group_peserta = 0;
let drawing = false;
const canvas = document.getElementById('signature');
const ctx = canvas.getContext('2d');

function tipePesertaSelected(val) {
    $("#group_peserta").val(null).trigger('change');
    $("#peserta_rapat").val(null).trigger('change');
    group_peserta = 0;

    if (val == 1) {
        tipe_peserta = 1;
        $('#input_group').hide().addClass("hidden");
        $('#input_peserta_rapat').show().removeClass("hidden");
        $('#input_peserta_luar').hide().addClass("hidden");
    } else if (val == 2) {
        tipe_peserta = 2;
        $('#input_group').show().removeClass("hidden");
        $('#input_peserta_rapat').hide().addClass("hidden");
        $('#input_peserta_luar').hide().addClass("hidden");
    } else if (val == 3) {
        tipe_peserta = 3;
        $('#input_group').hide().addClass("hidden");
        $('#input_peserta_rapat').hide().addClass("hidden");
        $('#input_peserta_luar').show().removeClass("hidden");
    }
}

function groupSelected(val) {
    if (tipe_peserta == 2) {
        group_peserta = val;
        $('#input_peserta_rapat').show().addClass("hidden");
    }
}

$('#group_peserta').on("select2:unselect", function (e) {
    tipePesertaSelected(2);
});

$('#group_peserta').select2({
    placeholder: 'Pilih Group / Unit',
    dropdownParent: $("#form_absensi"),
    allowClear: true,
    width: '100%',
    ajax: {
        url: base_url('absensi-rapat/getGroup'),
        type: 'GET',
        dataType: 'json',
        delay: 500,
        data: function (params) {
            var query = {
                q: params.term,
                page: params.page || 1,
                limit: 10,
                id_booking: $('#id_booking').val(),
            };
            return query;
        },
        processResults: function (data, params) {
            params.page = params.page || 1;
            return {
                results: data.results,
                pagination: {
                    more: (params.page * 10) < data.total_count
                }
            }
        },
        cache: true,
    },
    escapeMarkup: function (markup) {
        return markup;
    }
});

$("#peserta_rapat").select2({
    placeholder: 'Pilih Peserta',
    dropdownParent: $("#form_absensi"),
    allowClear: true,
    width: '100%',
    ajax: {
        url: base_url('absensi-rapat/getPeserta'),
        type: 'GET',
        dataType: 'json',
        delay: 500,
        data: function (params) {
            var query = {
                q: params.term,
                page: params.page || 1,
                limit: 10,
                tipe_peserta: tipe_peserta,
                group_peserta: group_peserta != 0 ? $("#group_peserta").val() : 0,
                id_booking: $('#id_booking').val(),
            };
            return query;
        },
        processResults: function (data, params) {
            params.page = params.page || 1;
            return {
                results: data.results,
                pagination: {
                    more: (params.page * 10) < data.total_count
                }
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) {
        return markup;
    }
});

$("#form_absensi").submit(function (event) {
    event.preventDefault();
    
    if (tipe_peserta == 1 || tipe_peserta == 2) {
        if ($("#peserta_rapat").select2('data').length == 0 || isCanvasBlank(canvas)) {
            swal({
                title: "Perhatian", 
                text: "Lengkapi kolom 'Nama Peserta' dan 'Tanda Tangan'!",
                icon: "warning",
                timer: 1500,
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
            });
        } else {
            const url = $(this).attr('action');
            const dataURL = canvas.toDataURL('image/png', 0.5);
            const formData = $(this).serialize() + '&isOutsideParticipant=0' + "&signature=" + dataURL;
            
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                dataType: "json",
                encode: true,
            }).done(function (result) {
                resetFormAbsensi();
                swal({
                    title: "Berhasil", 
                    text: result.response.nama + ", Anda telah mengisi presensi kehadiran.",
                    icon: "info",
                    timer: 1500,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                });
            }).fail(function(xhr, status, error) {
                console.error(error);
            });
        }
    } else {
        if ($("#peserta_luar").val() == '' || isCanvasBlank(canvas)) {
            swal({
                title: "Perhatian", 
                text: "Lengkapi kolom 'Nama Peserta' dan 'Tanda Tangan'!",
                icon: "warning",
                timer: 1500,
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
            });
        } else {
            const url = $(this).attr('action');
            const dataURL = canvas.toDataURL('image/png', 0.5);
            const formData = $(this).serialize() + '&isOutsideParticipant=1' + "&signature=" + dataURL;
            
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                dataType: "json",
                encode: true,
            }).done(function (result) {
                resetFormAbsensi()
                swal({
                    title: "Berhasil", 
                    text: result.response.nama + ", Anda telah mengisi presensi kehadiran.",
                    icon: "info",
                    timer: 1500,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                });
            }).fail(function(xhr, status, error) {
                console.error(error);
            });
        }
    }
});

// Sesuaikan resolusi canvas dengan ukuran tampilan CSS
function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    ctx.scale(ratio, ratio);
    ctx.strokeStyle = "#0D0D0D";
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
}

// Fungsi sederhana cek apakah canvas kosong
function isCanvasBlank(canvas) {
    const blank = document.createElement('canvas');
    blank.width = canvas.width;
    blank.height = canvas.height;
    return canvas.toDataURL() === blank.toDataURL();
}

window.addEventListener('resize', resizeCanvas);
resizeCanvas();

// Fungsi menggambar
function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
    return {
        x: clientX - rect.left,
        y: clientY - rect.top
    };
}

const startDrawing = (e) => {
    drawing = true;
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
};

const draw = (e) => {
    if (!drawing) return;
    const pos = getPos(e);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
};

const stopDrawing = () => {
    drawing = false;
};

// Event Listeners (Mouse & Touch)
canvas.addEventListener('mousedown', startDrawing);
canvas.addEventListener('mousemove', draw);
canvas.addEventListener('mouseup', stopDrawing);

canvas.addEventListener('touchstart', startDrawing);
canvas.addEventListener('touchmove', draw);
canvas.addEventListener('touchend', stopDrawing);

// Fitur Hapus
document.getElementById('clear').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
});

function resetFormAbsensi() {
    $("#group_peserta").val(null).trigger('change');
    $("#peserta_rapat").val(null).trigger('change');
    $("#tipe_peserta").val('');
    $("#peserta_luar").val('');

    $('#input_group').hide().addClass("hidden");
    $('#input_peserta_rapat').hide().addClass("hidden");
    $('#input_peserta_luar').hide().addClass("hidden");

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    tipe_peserta = 0;
    group_peserta = 0;
}