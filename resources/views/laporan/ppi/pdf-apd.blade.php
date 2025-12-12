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
    <h3><center>KEPATUHAN PENGGUNAAN APD - {{ $nama_unit }}</center></h3>
    <table class="table table-bordered">
        <tr>
            <th rowspan="2">Tanggal</th>
            <th rowspan="2">Nama Petugas</th>
            <th rowspan="2">Kegiatan</th>
            <th colspan="2">Masker</th>
            <th colspan="2">Sarung Tangan</th>
            <th colspan="2">Nurse Cap</th>
            <th colspan="2">Apron/Gown</th>
            <th colspan="2">Google/Face</th>
            <th colspan="2">Jumpsuit/Hazmat</th>
            <th colspan="2">Sepatu Pelindung</th> 
            <th colspan="2">Total</th>
        </tr>
        <tr>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Ya</th>
            <th>Tidak</th>
            <th>Sesuai</th>
            <th>Tidak</th>
        </tr>
        @php
            $totalSesuai = array(
                'masker' => 0,
                'sarung_tangan' => 0,
                'nurse_cap' => 0,
                'apron' => 0,
                'google_face' => 0,
                'jumpsuit_hazmat' => 0,
                'sepatu_pelindung' => 0,
            );
            $totalTidak = array(
                'masker' => 0,
                'sarung_tangan' => 0,
                'nurse_cap' => 0,
                'apron' => 0,
                'google_face' => 0,
                'jumpsuit_hazmat' => 0,
                'sepatu_pelindung' => 0,
            );
            $totalSesuaiAll = 0;
            $totalTidakAll = 0;
        @endphp
        @foreach($data as $val)
            @php
                // Determine if "Sesuai" or "Tidak" for each category
                $masker_sesuai = ($val->masker_tidak == 0) ? 1 : 0;
                $sarung_tangan_sesuai = ($val->sarung_tangan_tidak == 0) ? 1 : 0;
                $nurse_cap_sesuai = ($val->nurse_cap_tidak == 0) ? 1 : 0;
                $apron_sesuai = ($val->apron_tidak == 0) ? 1 : 0;
                $google_face_sesuai = ($val->kacamata_tidak == 0) ? 1 : 0;
                $jumpsuit_hazmat_sesuai = ($val->jumpsuit_tidak == 0) ? 1 : 0;
                $sepatu_pelindung_sesuai = ($val->sepatu_tidak == 0) ? 1 : 0;

                // Calculate the total "Tidak" for the current row
                $total_tidak = (
                    $val->masker_tidak || $val->sarung_tangan_tidak || 
                    $val->nurse_cap_tidak || $val->apron_tidak || 
                    $val->kacamata_tidak || $val->jumpsuit_tidak || 
                    $val->sepatu_tidak
                ) ? 1 : 0;

                // Calculate the total "Sesuai" for the current row
                $total_sesuai = $total_tidak ? 0 : 1;

                // Update totals
                $totalSesuai['masker'] += $masker_sesuai;
                $totalSesuai['sarung_tangan'] += $sarung_tangan_sesuai;
                $totalSesuai['nurse_cap'] += $nurse_cap_sesuai;
                $totalSesuai['apron'] += $apron_sesuai;
                $totalSesuai['google_face'] += $google_face_sesuai;
                $totalSesuai['jumpsuit_hazmat'] += $jumpsuit_hazmat_sesuai;
                $totalSesuai['sepatu_pelindung'] += $sepatu_pelindung_sesuai;

                $totalTidak['masker'] += $val->masker_tidak;
                $totalTidak['sarung_tangan'] += $val->sarung_tangan_tidak;
                $totalTidak['nurse_cap'] += $val->nurse_cap_tidak;
                $totalTidak['apron'] += $val->apron_tidak;
                $totalTidak['google_face'] += $val->kacamata_tidak;
                $totalTidak['jumpsuit_hazmat'] += $val->jumpsuit_tidak;
                $totalTidak['sepatu_pelindung'] += $val->sepatu_tidak;

                $totalSesuaiAll += $total_sesuai;
                $totalTidakAll += $total_tidak;
            @endphp
            <tr>
                <td>{{ $val->tanggal }}</td>
                <td>{{ $val->petugas }}</td>
                <td>{{ $val->tindakan_nama }}</td>
                <td>{{ $val->masker_ya }}</td>
                <td>{{ $val->masker_tidak }}</td>
                <td>{{ $val->sarung_tangan_ya }}</td>
                <td>{{ $val->sarung_tangan_tidak }}</td>
                <td>{{ $val->nurse_cap_ya }}</td>
                <td>{{ $val->nurse_cap_tidak }}</td>
                <td>{{ $val->apron_ya }}</td>
                <td>{{ $val->apron_tidak }}</td>
                <td>{{ $val->kacamata_ya }}</td>
                <td>{{ $val->kacamata_tidak }}</td>
                <td>{{ $val->jumpsuit_ya }}</td>
                <td>{{ $val->jumpsuit_tidak }}</td>
                <td>{{ $val->sepatu_ya }}</td>
                <td>{{ $val->sepatu_tidak }}</td>
                <td>{{ $total_sesuai }}</td>
                <td>{{ $total_tidak }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="3">Total</td>
            <td>{{ $totalSesuai['masker'] }}</td>
            <td>{{ $totalTidak['masker'] }}</td>
            <td>{{ $totalSesuai['sarung_tangan'] }}</td>
            <td>{{ $totalTidak['sarung_tangan'] }}</td>
            <td>{{ $totalSesuai['nurse_cap'] }}</td>
            <td>{{ $totalTidak['nurse_cap'] }}</td>
            <td>{{ $totalSesuai['apron'] }}</td>
            <td>{{ $totalTidak['apron'] }}</td>
            <td>{{ $totalSesuai['google_face'] }}</td>
            <td>{{ $totalTidak['google_face'] }}</td>
            <td>{{ $totalSesuai['jumpsuit_hazmat'] }}</td>
            <td>{{ $totalTidak['jumpsuit_hazmat'] }}</td>
            <td>{{ $totalSesuai['sepatu_pelindung'] }}</td>
            <td>{{ $totalTidak['sepatu_pelindung'] }}</td>
            <td>{{ $totalSesuaiAll }}</td>
            <td>{{ $totalTidakAll }}</td>
        </tr>
    </table>

    <table class="table table-bordered">
        <tr>
            <th colspan="2">KEPATUHAN PENGGUNAAN APD</th>
        </tr>
        <tr>
            <td>Jumlah pegawai yang memakai APD sesuai indikasi</td>
            <td>{{ $totalSesuaiAll }}</td>
        </tr>
        <tr>
            <td>Jumlah pegawai yang diamati</td>
            <td>{{ count($data) }}</td>
        </tr>
        <tr>
            <td>Persentase Kepatuhan</td>
            <td>
                @if(count($data) > 0)
                    {{ number_format(($totalSesuaiAll / count($data)) * 100, 2) }}%
                @else
                    0.00%
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
