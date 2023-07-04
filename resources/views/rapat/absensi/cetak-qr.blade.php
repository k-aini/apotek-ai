<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report</title>
    <script src="{{ asset('/plugins/qrcode/qrcode.js') }}"></script>
</head>

<body>
    <h2 style="text-align: center;">E-PRESENSI <br><small>Built With Laravel 8 & PHP 8</small></h2>
    <hr>
    <p style="text-align: center; font-weight: bold;">QR Code Presensi {{ $absensi->nama }}</p>
    <center>
        <div id="qr-event"></div>
    </center>
</body>
<script>
    new QRCode(document.getElementById("qr-event"), "{{ $kode }}");
    setTimeout(() => {
        window.print();
    }, 500);
</script>
</html>