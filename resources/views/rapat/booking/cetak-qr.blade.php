    <h2 style="text-align: center;">E-PRESENSI KSH SEMARANG<br></h2>
    <p style="text-align: center;">Jl. Puri Anjasmoro No.G1 / 28, Tawangsari, Kec. Semarang Barat, Kota Semarang, Jawa Tengah 50144</p>
    <hr>
    <p style="text-align: center;">
        QR Code Presensi <br>
        <span style="font-size: 24px; font-weight: 600;">{{ $absensi->tema }}</span>
    </p>
    <center>
    {{ $qr }}
    </center>

<script>
    window.onload = function() {
        window.print();
    };
</script>
