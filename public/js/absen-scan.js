// var html5QrCode;

// $(function () {

//   _babelPolyfill = false;
//   html5QrCode = new Html5Qrcode("preview");
//   const config = { fps: 10 };

//   $('#form-modal').on('hidden.bs.modal', function () {
//     if (html5QrCode.getState() == 2) {
//       html5QrCode.stop().then((ignore) => { 
//         // QR Code scanning is stopped.

//       }).catch((err) => {
//         console.log("Cant stop camera");
//         // Stop failed, handle it.
//       });
//     }
//   });


//   console.log('Start camera')
//     // If you want to prefer front camera
//     html5QrCode.start(
//       {
//        // facingMode: "user"
//         facingMode: "environment"
//       },
//       config,
//       onScanSuccess);

// });

// function onScanSuccess(decodedText, decodedResult) {
//     console.log(decodedText)
// swalgi({
//     title: "Informasi",
//     html: "<strong>Scan QrCode Berhasil</strong>",
//     text: "scan absen ",
//     icon: "info",
//     allowOutsideClick: false,
//     allowEscapeKey: false,
//     allowEnterKey: false,
//   }).then((result) => {
//     $.ajax({
//       type: "POST",
//       url: base_url('absen/insertData'), 
//       data: {
//         "param": decodedText
//         , '_token': $('meta[name="csrf-token"]').attr('content')
//       },
//       beforeSend: function () {
//         disabled();
//       },
//       success: function (obj) {
//         enabled();
//         console.log(obj);
//         if (obj.metadata.code === 200) {
//           toastbs(obj.metadata.message, 'Berhasil', 'info');

//         } else {
//           toastbs(obj.metadata.message, 'Kesalahan', 'error');
//         }
//       },
//       error: function (event, textStatus, errorThrown) {
//         enabled();
//         pharseError(event, errorThrown);
//       }
//     });

//     html5QrCode.resume();
//     $('#form-modal').modal('hide');
//   });
//   html5QrCode.pause(true);

// }

var html5QrCode;

$(function () {

  _babelPolyfill = false;
  html5QrCode = new Html5Qrcode("preview");
  const config = { fps: 10 };

  $('#form-modal').on('hidden.bs.modal', function () {
    if (html5QrCode.getState() == 2) {
      html5QrCode.stop().then((ignore) => {
        // QR Code scanning is stopped.

      }).catch((err) => {
        console.log("Cant stop camera");
        // Stop failed, handle it.
      });
    }
  });


  console.log('Start camera')
    // If you want to prefer front camera
    html5QrCode.start(
      {
       // facingMode: "user"
        facingMode: "environment"
      },
      config,
      onScanSuccess);

});

function onScanSuccess(decodedText, decodedResult) {
    console.log(decodedText)
swal({
    title: "Informasi", 
    html: "<strong>Scan QrCode Berhasil</strong>",
    icon: "info",
    allowOutsideClick: false,
    allowEscapeKey: false,
    allowEnterKey: false,
  }).then((result) => {
    $.ajax({
      type: "POST",
      url: base_url('absen/insertData'),
      data: {
        "param": decodedText
        , '_token': $('meta[name="csrf-token"]').attr('content')
      },
      beforeSend: function () {
        disabled();
      },
      success: function (obj) {
        enabled();
        console.log(obj);
        if (obj.metadata.code === 200) {
          toastbs(obj.metadata.message, 'Berhasil', 'info');

        } else {
          toastbs(obj.metadata.message, 'Kesalahan', 'error');
        }
      },
      error: function (event, textStatus, errorThrown) {
        enabled();
        pharseError(event, errorThrown);
      }
    });

    html5QrCode.resume();
    $('#form-modal').modal('show');
  });
  html5QrCode.pause(true);

}