<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-image: url('{{ asset("/storage/image/image-14.png") }}');
            background-repeat: repeat;
            background-attachment: fixed;
            background-size: 100% 100%;
        }
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                background-image: url('{{ asset("/storage/image/image-14.png") }}');
                background-repeat: repeat;
                background-attachment: fixed;
                background-size: 100% 100%;
            }
        }
    </style>
</head>
<body>
<div >
    <center>
    <img src="{{ asset("/storage/image/image-14.png") }}" alt="Image 14" width="300">
    </center>
</div>
<h2 style="text-align: center;">UNDANGAN RAPAT<br></h2>
    <p style="text-align: center;">Jl. Puri Anjasmoro No.G1 / 28, Tawangsari, Kec. Semarang Barat, Kota Semarang, Jawa Tengah 50144</p>
    <hr>
    <p style="text-align: center; font-weight: bold;">QR Code Undangan Tama:  {{ $absensi->rapat->tema }}</p>
    <table class="display" width=100%>
        <tr >
            <th rowspan="4" >{{ $qr }}</th>
            <th align='left' >NAME / NAMA</th>
        </tr>
		<tr>
		  <th align='left'>{{$absensi->nama}}</th>
        </tr>
        <tr>
		  <th align='left'>TIKET NO</th>
        </tr>
        <tr>
		  <th align='left'>{{$absensi->id}}</th>
        </tr>
    
    </table>

<script>
    window.onload = function() {
        window.print();
    };
</script>
</body>
</html>