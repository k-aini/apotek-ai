$(function () {
    $(".btn-submit").click(function () {
        submitundangan();
    });

    var tanggal = new Date($('#tanggal').val());
    var tglstr  = tanggal.toLocaleDateString('id-ID', {year: 'numeric', month: 'long', day: 'numeric' });
    var tglhr   = tanggal.toLocaleDateString('id-ID', { weekday: 'long' });
    var today   = new Date();
    var jam     = today.getHours(); 
    var waktu   = '';

    if (jam >= 5 && jam < 10) {
    waktu = "Pagi";
    } else if (jam >= 10 && jam < 15) {
    waktu = "Siang";
    } else if (jam >= 15 && jam < 18) {
    waktu = "Sore";
    } else {
    waktu = "Malam";
    }

    // var awal    = $('#jamawal').val();
    // var splitm  = awal.split(":");
    // var mulai   = splitm[0] + ":" +splitm[1];
    // var akhir   = $('#jamawal').val();
    // var splits  = akhir.split(":");
    // var seles   = splits[0] + ":" +splits[1];
    
    // var text = "Selamat "+waktu +", mohon ijin untuk mengundang Bapak dan Ibu sekalian pada rapat yang akan diselenggarakan pada, \n Hari : "+tglhr+ "\n Tanggal : "+tglstr+ "\n Jam : "+mulai+" - "+seles+ " WIB \n Tempat : "+$('#namaruangan').val()+ " \n Agenda : "+$('#tema').val();
    // text+= "\n\n Diharapkan Bapak dan Ibu hadir 15 menit sebelum rapat dimulai. Jika berhalangan hadir bisa konfirmasi absen atau bergabung melalui link zoom dibawah ini : \n";
    // text+= "\n (ISI LINK ZOOM DAN MEETING ID BESERTA PASSWORD)";
    // text+= "\n\n Terimakasih atas perhatiannya.";
    // $("#isiundangan").val(text);

});

function submitundangan() {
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
            console.log(obj);
            if (obj.metadata.code === 200) {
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