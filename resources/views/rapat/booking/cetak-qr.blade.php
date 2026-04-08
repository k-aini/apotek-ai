<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>QR Code - {{ $result->tema }}</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            max-height: 100vh;
        }
        .kop-surat {
            width: 100%;
            display: flex;
            border-bottom: 2px solid #303030;
            padding: 12px 0;
        }
        .h-1 {
            text-align: center;
            font-size: 24px;
            font-weight: 400;
            letter-spacing: 1;
        }
        .p {
            text-align: center;
            font-size: 16px;
            font-weight: 400;
        }
        .semibold {
            font-weight: 700;
        }
        .container {
            display: flex;
            align-items: center;
            justify-content: center; 
        }
        .card {
            background-color: #fff;
            padding: 6px;
            box-shadow: #303030;
        }
        table, table tr td {
            padding: 4px 8px;
            border: 1px solid #303030;
            border-collapse: collapse;
            align-content: start;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            color: #fff;
            padding: 15px;
            text-align: center;
            z-index: 997;
            padding: 12px 18px;
            background-color: #009cb1;
        }
        .footer-link {
            position: relative;
            font-size: 12px;
            font-weight: 400;
            text-decoration: none;
            color: #fff;
            pointer-events: auto !important;
            z-index: 999;
        }
        .media-list {
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .media-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .media-item > svg {
            border-radius: 50%;
            padding: 4px;
            background-color: #fff;
            width: auto;
            height: 30px;
            fill: #009cb1;
        }
        @media print {
            .footer {
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact;
                color: #fff !important;
                background-color: #009cb1 !important;
            }
        }
    </style>
</head>
<body>
    <div>
        <div class="kop-surat">
            <img src="{{ asset("/storage/image/kop_atas_bintang1.jpg") }}" alt="" style="margin: 0 auto;">
        </div>
        <h2 class="h-1" style="margin-bottom: 24px;">Presensi Kehadiran</h2>
        <div class="container">
            <div class="card">
                {{ $qr }}
            </div>
        </div>
        <p class="p" style="text-align: center;">Scan QR-Code diatas menggunakan kamera smartphone.</p>
        
        <div class="container">
            <table class="mt-6">
                <tr>
                    <td width="120px">Tanggal</td>
                    <td width="330px">{{ date('d F Y', strtotime($result->tgl)) }}</td>
                </tr>
                <tr>
                    <td>Jam</td>
                    <td>{{ date('H:i', strtotime($result->jam_mulai)) }} — {{ date('H:i', strtotime($result->jam_selesai)) }}</td>
                </tr>
                <tr>
                    <td>Tempat</td>
                    <td>{{ $result->ruang }}</td>
                </tr>
                <tr>
                    <td>Tema</td>
                    <td>{{ $result->tema }}</td>
                </tr>
            </table>
        </div>
    </div>
    <footer class="footer">
        <div class="media-list">
            <div class="media-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path d="M544.5 273.9C500.5 274 457.5 260.3 421.7 234.7L421.7 413.4C421.7 446.5 411.6 478.8 392.7 506C373.8 533.2 347.1 554 316.1 565.6C285.1 577.2 251.3 579.1 219.2 570.9C187.1 562.7 158.3 545 136.5 520.1C114.7 495.2 101.2 464.1 97.5 431.2C93.8 398.3 100.4 365.1 116.1 336C131.8 306.9 156.1 283.3 185.7 268.3C215.3 253.3 248.6 247.8 281.4 252.3L281.4 342.2C266.4 337.5 250.3 337.6 235.4 342.6C220.5 347.6 207.5 357.2 198.4 369.9C189.3 382.6 184.4 398 184.5 413.8C184.6 429.6 189.7 444.8 199 457.5C208.3 470.2 221.4 479.6 236.4 484.4C251.4 489.2 267.5 489.2 282.4 484.3C297.3 479.4 310.4 469.9 319.6 457.2C328.8 444.5 333.8 429.1 333.8 413.4L333.8 64L421.8 64C421.7 71.4 422.4 78.9 423.7 86.2C426.8 102.5 433.1 118.1 442.4 131.9C451.7 145.7 463.7 157.5 477.6 166.5C497.5 179.6 520.8 186.6 544.6 186.6L544.6 274z"/>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z"/>
                </svg>
                <a href="https://www.instagram.com/rskeluargasehat_semarang/" target="_blank" class="footer-link">rskeluargasehat_semarang</a>
            </div>
            <div class="media-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z"/>
                </svg>
                <a href="https://www.facebook.com/rskeluargasehat/" target="_blank" class="footer-link">RS Keluarga Sehat Semarang</a>
            </div>
            <div class="media-item">
                
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/>
                </svg>
                <a href="https://www.youtube.com/@KSHChannel" target="_blank" class="footer-link">KSH Channel</a>
            </div>
            <div class="media-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                    <!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                    <path d="M415.9 344L225 344C227.9 408.5 242.2 467.9 262.5 511.4C273.9 535.9 286.2 553.2 297.6 563.8C308.8 574.3 316.5 576 320.5 576C324.5 576 332.2 574.3 343.4 563.8C354.8 553.2 367.1 535.8 378.5 511.4C398.8 467.9 413.1 408.5 416 344zM224.9 296L415.8 296C413 231.5 398.7 172.1 378.4 128.6C367 104.2 354.7 86.8 343.3 76.2C332.1 65.7 324.4 64 320.4 64C316.4 64 308.7 65.7 297.5 76.2C286.1 86.8 273.8 104.2 262.4 128.6C242.1 172.1 227.8 231.5 224.9 296zM176.9 296C180.4 210.4 202.5 130.9 234.8 78.7C142.7 111.3 74.9 195.2 65.5 296L176.9 296zM65.5 344C74.9 444.8 142.7 528.7 234.8 561.3C202.5 509.1 180.4 429.6 176.9 344L65.5 344zM463.9 344C460.4 429.6 438.3 509.1 406 561.3C498.1 528.6 565.9 444.8 575.3 344L463.9 344zM575.3 296C565.9 195.2 498.1 111.3 406 78.7C438.3 130.9 460.4 210.4 463.9 296L575.3 296z"/>
                </svg>
                <a href="https://ksh.kshgroup.co.id/" target="_blank" class="footer-link">www.kshgroup.co.id</a>
            </div>
        </div>
  </footer>
</body>

<script>
    window.onload = function() {
        window.print();
    };
</script>
</html>