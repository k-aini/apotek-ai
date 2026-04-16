let tipe_peserta = 0;
let id_unit = null;
let drawing = false;
let last_width = window.innerWidth;
const canvas = document.getElementById('signature');
const ctx = canvas.getContext('2d');

const data_rapat = document.getElementById('data-rapat')
const id_booking = data_rapat.dataset.idBooking;
const tanggal_rapat = new Date(data_rapat.dataset.tanggal).setHours(0, 0, 0, 0);
const jam_mulai = data_rapat.dataset.jamMulai.split(':');
const jam_selesai = data_rapat.dataset.jamSelesai.split(':');

const EVENT = {
    startH: parseInt(jam_mulai[0]),
    startM: parseInt(jam_mulai[1]),
    endH: parseInt(jam_selesai[0]),
    endM: parseInt(jam_selesai[1]),
}

$(document).ready(function(){
    $('#input_group #id_unit').prop('disabled', true);
    
    $('#id_unit').select2({
    placeholder: 'Pilih Unit',
    dropdownParent: $("#form_absensi"),
    allowClear: true,
    width: '100%',
    ajax: {
        url: base_url('absensi-rapat/getUnit'),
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
                id_unit: id_unit != 0 ? $("#id_unit").val() : 0,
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
});

function tipePesertaSelected(val) {
    $("#id_unit").val(null).trigger('change');
    $("#peserta_rapat").val(null).trigger('change');
    id_unit = 0;

    if (val == 1) {
        tipe_peserta = 1;
        $('#input_group #id_unit').prop('disabled', true);
        $('#input_peserta_rapat').show().removeClass("hidden");
        $('#input_peserta_luar').hide().addClass("hidden");
    } else if (val == 2) {
        tipe_peserta = 2;
        $('#input_group #id_unit').prop('disabled', false);
        $('#input_peserta_rapat').hide().addClass("hidden");
        $('#input_peserta_luar').hide().addClass("hidden");
    } else if (val == 3) {
        tipe_peserta = 3;
        $('#input_group #id_unit').prop('disabled', true);
        $('#input_peserta_rapat').hide().addClass("hidden");
        $('#input_peserta_luar').show().removeClass("hidden");
    }
}

function groupSelected(val) {
    if (tipe_peserta == 2) {
        id_unit = val;
        $('#input_peserta_rapat').show().addClass("hidden");
    }
}

$('#id_unit').on("select2:unselect", function (e) {
    tipePesertaSelected(2);
});

$("#form_absensi").submit(function (event) {
    event.preventDefault();
    
    if (tipe_peserta == 1 || tipe_peserta == 2) {
        if ($("#peserta_rapat").select2('data').length == 0 || isCanvasBlank(canvas)) {
            swal({
                title: "Perhatian", 
                text: "Lengkapi kolom Nama Peserta dan Tanda Tangan!",
                icon: "warning",
                timer: 3000,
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
                    text: result.response.nama + " telah mengisi presensi kehadiran.",
                    icon: "info",
                    timer: 3000,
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

function resetFormAbsensi() {
    $("#id_unit").val(null).trigger('change');
    $("#peserta_rapat").val(null).trigger('change');
    $("#tipe_peserta").val('');
    $("#peserta_luar").val('');

    $('#input_group #id_unit').prop('disabled', true);
    $('#input_peserta_rapat').hide().addClass("hidden");
    $('#input_peserta_luar').hide().addClass("hidden");

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    tipe_peserta = 0;
    id_unit = 0;
}

// Signature Function
function resizeCanvas() {
    const tempImage = canvas.toDataURL();

    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    // ctx.scale(ratio, ratio);

    ctx.strokeStyle = "#0D0D0D";
    ctx.lineWidth = 2;
    ctx.lineCap = "round";

    const img = new Image();
    img.onload = () => ctx.drawImage(img, 0, 0, canvas.offsetWidth, canvas.offsetHeight);
    img.src = tempImage;
}

// Fungsi cek apakah canvas kosong
function isCanvasBlank(canvas) {
    const blank = document.createElement('canvas');
    blank.width = canvas.width;
    blank.height = canvas.height;
    return canvas.toDataURL() === blank.toDataURL();
}

window.addEventListener('resize', () => {
    if (window.innerWidth !== last_width) {
        last_width = window.innerWidth;
        resizeCanvas();
    }
});
// resizeCanvas();

// Fungsi menggambar
function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    const clientY = e.touches ? e.touches[0].clientY : e.clientY;

    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;

    return {
        x: (clientX - rect.left) * scaleX,
        y: (clientY - rect.top) * scaleY,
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
canvas.addEventListener('touchstart', (e) => {
    if (e.target === canvas) {
        e.preventDefault();
        startDrawing(e);
    }
}, { passive: false });
canvas.addEventListener('touchmove', (e) => {
    if (e.target === canvas) {
        e.preventDefault();
        draw(e);
    }
}, { passive: false });
canvas.addEventListener('touchend', stopDrawing);

// Fitur Hapus
document.getElementById('clear').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
});

function drawRange() {
    const radius = 92; 
    const cx = 100;    
    const cy = 100;    
    
    // 1. Konversi jam:menit ke posisi desimal (0-12)
    let startPos = (EVENT.startH % 12) + (EVENT.startM / 60);
    let endPos = (EVENT.endH % 12) + (EVENT.endM / 60);
    
    // 2. Konversi ke derajat (1 jam = 30 derajat)
    const startAngle = startPos * 30;
    const endAngle = endPos * 30;
    
    // 3. Hitung selisih derajat searah jarum jam
    let sweepAngle = endAngle - startAngle;
    if (sweepAngle < 0) sweepAngle += 360; // Jika melewati angka 12, tambahkan satu putaran penuh

    // 4. Kalkulasi koordinat (Sama seperti sebelumnya, -90 agar 0 derajat di angka 12)
    const startRad = (Math.PI * (startAngle)) / 180;
    const endRad = (Math.PI * (endAngle)) / 180;

    const x1 = cx + radius * Math.cos(startRad);
    const y1 = cy + radius * Math.sin(startRad);
    const x2 = cx + radius * Math.cos(endRad);
    const y2 = cy + radius * Math.sin(endRad);

    // Flag untuk SVG Arc
    const largeArcFlag = sweepAngle > 180 ? 1 : 0;
    const sweepFlag = 1;
    
    const pathData = `M ${cx} ${cy} L ${x1} ${y1} A ${radius} ${radius} 0 ${largeArcFlag} ${sweepFlag} ${x2} ${y2} Z`;
    document.getElementById('event-range').setAttribute('d', pathData);
}

function updateClock() {
    const now = new Date();
    const curH = now.getHours();
    const curM = now.getMinutes();
    const curS = now.getSeconds();

    const sDeg = curS * 6;
    const mDeg = (curM * 6) + (curS / 60) * 6;
    const hDeg = ((curH % 12) * 30) + (curM / 60) * 30;

    const secHand = document.getElementById('second');
    const minHand = document.getElementById('minute');
    const hourHand = document.getElementById('hour');

    if (secHand) secHand.style.transform = `rotate(${sDeg}deg)`;
    if (minHand) minHand.style.transform = `rotate(${mDeg}deg)`;
    if (hourHand) hourHand.style.transform = `rotate(${hDeg}deg)`;

    const nowTotal = curH * 60 + curM;
    const startTotal = EVENT.startH * 60 + EVENT.startM;
    const endTotal = EVENT.endH * 60 + EVENT.endM;

    const eventPath = document.getElementById('event-range');
    const badgeEl = document.getElementById('badge-status');

    if (tanggal_rapat == now.setHours(0, 0, 0, 0)) {
        if (nowTotal >= startTotal && nowTotal < endTotal) {
            eventPath.setAttribute('fill', '#fbc02d'); // Kuning (Aktif)
            eventPath.setAttribute('stroke', '#f9a825');
            if(badgeEl) badgeEl.innerText = "SEDANG BERLANGSUNG";
        } else if (nowTotal >= endTotal) {
            eventPath.setAttribute('fill', '#ef5350'); // Merah (Selesai)
            eventPath.setAttribute('stroke', '#c62828');
            if(badgeEl) badgeEl.innerText = "ACARA SELESAI";
        } else {
            eventPath.setAttribute('fill', '#2196F3'); // Biru (Mendatang)
            eventPath.setAttribute('stroke', '#1976D2');
            if(badgeEl) badgeEl.innerText = "BELUM DIMULAI";
        }
    } else if (tanggal_rapat < now.setHours(0, 0, 0, 0)) {
        eventPath.setAttribute('fill', '#ef5350');
        eventPath.setAttribute('stroke', '#c62828');
        if(badgeEl) badgeEl.innerText = "ACARA SELESAI";
    } else {
        eventPath.setAttribute('fill', '#2196F3');
        eventPath.setAttribute('stroke', '#1976D2');
        if(badgeEl) badgeEl.innerText = "BELUM DIMULAI";
    }

    // 3. UPDATE TEKS DIGITAL (Optional)
    const digitalEl = document.getElementById('time-display');
    if(digitalEl) {
        digitalEl.innerText = `${String(curH).padStart(2, '0')}:${String(curM).padStart(2, '0')}:${String(curS).padStart(2, '0')}`;
    }
}

drawRange();
updateClock();
setInterval(updateClock, 1000);