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
    <h3><center>KEPATUHAN PENGGUNAAN CUCI TANGAN - {{ $unit_cuci }}</center></h3>

    @foreach($groupedData as $month => $data)
        @php
            $bulanNama = date('F', strtotime($month . '-01'));
            $daysInMonth = date('t', strtotime($month . '-01'));
        @endphp
        <table class="table table-bordered">
            <tr>
                <th>Bulan</th>
                <th colspan="{{ $daysInMonth }}">{{ $bulanNama }}</th>
            </tr>
            <tr>
                <th>{{ strtoupper($bulanNama) }}</th>
                @for($i = 1; $i <= $daysInMonth; $i++)
                    <th>{{ $i }}</th>
                @endfor
                <th>TOTAL</th>
            </tr>
            <tr>
                <td>Tanggal</td>
                @foreach(range(1, $daysInMonth) as $day)
                    <td>{{ $day }}</td>
                @endforeach
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>NUM</td>
                @php
                    $totalNum = 0;
                @endphp
                @foreach(range(1, $daysInMonth) as $day)
                    @php
                        $num = 0;
                        foreach($data as $record) {
                            if (date('j', strtotime($record->tanggal)) == $day) {
                                $num = $record->num;
                            }
                        }
                        $totalNum += $num;
                    @endphp
                    <td>{{ $num }}</td>
                @endforeach
                <td>{{ $totalNum }}</td>
            </tr>
            <tr>
                <td>DENUM</td>
                @php
                    $totalDenum = 0;
                @endphp
                @foreach(range(1, $daysInMonth) as $day)
                    @php
                        $denum = 0;
                        foreach($data as $record) {
                            if (date('j', strtotime($record->tanggal)) == $day) {
                                $denum = $record->denum;
                            }
                        }
                        $totalDenum += $denum;
                    @endphp
                    <td>{{ $denum }}</td>
                @endforeach
                <td>{{ $totalDenum }}</td>
            </tr>
            <tr>
                <td>HASIL</td>
                @foreach(range(1, $daysInMonth) as $day)
                    @php
                        $num = 0;
                        $denum = 0;
                        foreach($data as $record) {
                            if (date('j', strtotime($record->tanggal)) == $day) {
                                $num = $record->num;
                                $denum = $record->denum;
                            }
                        }
                        $hasil = ($denum > 0) ? round(($num / $denum) * 100, 2) . '%' : '0%';
                    @endphp
                    <td>{{ $hasil }}</td>
                @endforeach
                @php
                    $totalHasil = ($totalDenum > 0) ? round(($totalNum / $totalDenum) * 100, 2) . '%' : '0%';
                @endphp
                <td>{{ $totalHasil }}</td>
            </tr>
            <tr>
                <td>STANDAR</td>
                <td colspan="{{ $daysInMonth + 1 }}">100%</td>
            </tr>
        </table>
    @endforeach
</body>
</html>
