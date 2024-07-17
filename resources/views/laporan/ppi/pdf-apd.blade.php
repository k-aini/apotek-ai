<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data APD</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #808080;
            color: white;
        }
    </style>
</head>
<body>
    <table class="table table-bordered">
        <tr>
          <th rowspan="2">Tanggal</th>
          <th rowspan="2">Nama Petugas</th>
          <th rowspan="2">Kegiatan</th>
          <th colspan="2">Masker</th>
          <th colspan="2">Sarung Tangan </th>
          <th colspan="2">Nurse Cap </th>
          <th colspan="2">Apron/Gown </th>
          <th colspan="2">Google/Face </th>
          <th colspan="2">Jumpsuit/Hazmat </th>
          <th colspan="2">Sepatu Pelindung</th>
        </tr>
        <tr>
            <th> (Ya)</th>
            <th>(Tidak)</th>
            <th> (Ya)</th>
            <th> (Tidak)</th>
            <th>(Ya)</th>
            <th>(Tidak)</th>
            <th> (Ya)</th>
            <th>(Tidak)</th>
            <th>Shield (Ya)</th>
            <th>Shield (Tidak)</th>
            <th> (Ya)</th>
            <th> (Tidak)</th>
            <th> (Ya)</th>
            <th> (Tidak)</th>
        </tr>
        @foreach($data as $val)
            @php
                // Inisialisasi nilai perlindungan diri
                $maskerYa = $maskerTidak = $sarungTanganYa = $sarungTanganTidak = 0;
                $nurseCapYa = $nurseCapTidak = $apronYa = $apronTidak = 0;
                $googleYa = $googleTidak = $jumpsuitYa = $jumpsuitTidak = 0;
                $sepatuYa = $sepatuTidak = 0;

                // Memeriksa nilai dan jenis perlindungan diri
                switch ($val->cuci_tangan) {
                    case 'MASKER':
                        if ($val->nilai == 100) {
                            $maskerYa = 1;
                        } else if ($val->nilai == 0) {
                            $maskerTidak = 1;
                        }
                        break;
                    case 'SARUNG TANGAN':
                        if ($val->nilai == 100) {
                            $sarungTanganYa = 1;
                        } else if ($val->nilai == 0) {
                            $sarungTanganTidak = 1;
                        }
                        break;
                    case 'NURSE CAP/PELINDUNG KEPALA':
                        if ($val->nilai == 100) {
                            $nurseCapYa = 1;
                        } else if ($val->nilai == 0) {
                            $nurseCapTidak = 1;
                        }
                        break;
                    case 'APRON':
                        if ($val->nilai == 100) {
                            $apronYa = 1;
                        } else if ($val->nilai == 0) {
                            $apronTidak = 1;
                        }
                        break;
                    case 'KACAMATA/GOOGLE':
                        if ($val->nilai == 100) {
                            $googleYa = 1;
                        } else if ($val->nilai == 0) {
                            $googleTidak = 1;
                        }
                        break;
                    case 'Jumpsuit/Hazmat':
                        if ($val->nilai == 100) {
                            $jumpsuitYa = 1;
                        } else if ($val->nilai == 0) {
                            $jumpsuitTidak = 1;
                        }
                        break;
                    case 'SEPATU':
                        if ($val->nilai == 100) {
                            $sepatuYa = 1;
                        } else if ($val->nilai == 0) {
                            $sepatuTidak = 1;
                        }
                        break;
                }
            @endphp
            <tr>
                <td>{{ $val->tanggal }}</td>
                <td>{{ $val->petugas }}</td>
                <td>{{ $val->tindakan_nama }}</td>
                <td>{{ $maskerYa }}</td>
                <td>{{ $maskerTidak }}</td>
                <td>{{ $sarungTanganYa }}</td>
                <td>{{ $sarungTanganTidak }}</td>
                <td>{{ $nurseCapYa }}</td>
                <td>{{ $nurseCapTidak }}</td>
                <td>{{ $apronYa }}</td>
                <td>{{ $apronTidak }}</td>
                <td>{{ $googleYa }}</td>
                <td>{{ $googleTidak }}</td>
                <td>{{ $jumpsuitYa }}</td>
                <td>{{ $jumpsuitTidak }}</td>
                <td>{{ $sepatuYa }}</td>
                <td>{{ $sepatuTidak }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
