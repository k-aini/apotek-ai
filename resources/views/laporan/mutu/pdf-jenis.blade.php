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
            margin-bottom: 20px;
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
    <h3><center>REKAP PENCAPAIAN MUTU KSH BULAN {{ $tgl_mulai_jenis . ' S/D BULAN ' . $tgl_selesai_jenis }}</center></h3>

    <table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
        <tr bgcolor='#808080'>
            <th>NO</th>
            <th>NAMA INDIKATOR MUTU</th>
            <th>PERIODE</th>
            <th>JENIS INDIKATOR MUTU</th>
            <th>UNIT PENGINPUT</th> <!-- Kolom baru -->
            <th>NUMERATOR (SUM)</th>
            <th>DENOMINATOR (SUM)</th>
            <th>CAPAIAN</th>
        </tr>

        @php
            $no = 1;
            $totalNum = 0; // To track the total numerator
            $totalDenum = 0; // To track the total denominator
            $bulanNames = [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            ];
        @endphp

        @foreach($data as $row)
            @php
                $namaBulan = $bulanNames[$row->bulan] ?? $row->bulan;
                $totalNum += $row->total_num;
                $totalDenum += $row->total_denum;
            @endphp
            <tr>
                <td style="text-align: center;">{{ $no }}</td>
                <td style="text-align: center;">{{ $row->indikator_nama }}</td>
                <td style="text-align: center;">{{ $namaBulan . ' ' . $row->tahun }}</td>
                <td style="text-align: center;">{{ $row->nama_jenis }}</td>
                <td style="text-align: center;">{{ $row->nama_unit }}</td> <!-- Tampilkan nama unit -->
                <td style="text-align: center;">{{ $row->total_num }}</td>
                <td style="text-align: center;">{{ $row->total_denum }}</td>
                <td style="text-align: center;">{{ number_format($row->avg_hasil, 2) }}%</td>
            </tr>
            @php
                $no++;
            @endphp
        @endforeach

        <tr bgcolor="#f0f0f0">
            <th colspan="5">Total</th>
            <th>{{ $totalNum }}</th>
            <th>{{ $totalDenum }}</th> 
            <th></th> 
        </tr>
    </table>
</body>

<script src="{{ asset('/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/js/mutu-formIndikator.js?v='.rand(1,9)) }}"></script>

</html>
