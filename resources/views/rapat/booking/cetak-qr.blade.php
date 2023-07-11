
<body>
    <h2 style="text-align: center;">E-PRESENSI KSH SEMARANG<br></h2>
    <p style="text-align: center;">Jl. Puri Anjasmoro No.G1 / 28, Tawangsari, Kec. Semarang Barat, Kota Semarang, Jawa Tengah 50144</p>
    <hr>
    <p style="text-align: center; font-weight: bold;">QR Code Presensi {{ $absensi->id_booking }}</p>
    <center>
        <div id="qr-event"></div>
    </center>
</body>
<script>
    new QRCode(document.getElementById("qr-event"), "{{ $id_booking }}");
    setTimeout(() => {
        window.print();
    }, 500);
</script>
