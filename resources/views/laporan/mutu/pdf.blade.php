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
        .status-ok {
            background-color: #ffffff; /* White background for status 1 */
        }
        .status-error {
            background-color: #ffcccc; /* Light red background for status not 1 */
        }
    </style>
</head>
<body>
    <h3><center>LAPORAN MUTU UNIT</center></h3>

    @foreach($groupedData as $unit_id => $indikatorGroups)
        @php
            $unitName = optional($indikatorGroups->first()->first()->indikatorUnit->unit)->nama; // Retrieve unit name
        @endphp

        <h4><center>Unit: {{ $unitName }}</center></h4>

        @foreach($indikatorGroups as $indikator_id => $data)
            @php
                $indikator = optional($data->first()->indikator);
                $Capaian = ($indikator->formula == 1) ? 'NUM/DENUM x 100%' : 'NUM';
                $indikatorName = $indikator->nama;
                $DataNum = $indikator->num;
                $DataDenum = $indikator->denum;
                $dataCapaian = $indikator->ukuran . ' ' . $indikator->standar;
                $groupedDataByMonth = $data->groupBy(function($item) {
                    return \Illuminate\Support\Carbon::parse($item->tgl_tran)->format('Y-m'); // Group by year-month
                });
            @endphp

            <h5><center>Indikator: {{ $indikatorName }}</center></h5>

            @foreach($groupedDataByMonth as $month => $data)
                @php
                    $bulanNama = date('F', strtotime($month . '-01'));
                    $daysInMonth = date('t', strtotime($month . '-01'));
                @endphp
                <!-- <table>
                    <tr>
                        <th>Bulan</th>
                        <th colspan="{{ $daysInMonth + 2 }}">{{ $bulanNama }}</th>
                    </tr>
                    <tr>
                        <th>{{ strtoupper($bulanNama) }}</th>
                        <th></th>
                        @for($i = 1; $i <= $daysInMonth; $i++)
                            <th>{{ $i }}</th>
                        @endfor
                        <th>TOTAL</th>
                    </tr>
                    <tr>
                        <td>NUMERATOR</td>
                        <td>{{$DataNum}}</td>
                        @php
                            $totalNum = 0;
                        @endphp
                        @foreach(range(1, $daysInMonth) as $day)
                            @php
                                $item = $data->where('tgl_tran', date('Y-m-d', strtotime($month . '-' . $day)))->first();
                                $num = $item ? $item->num : 0;
                                $totalNum += $num;
                                $statusClass = $item && $item->status == 1 ? 'status-ok' : ($item ? 'status-error' : '');
                            @endphp
                            <td class="{{ $statusClass }}">{{ $num }}</td>
                        @endforeach
                        <td>{{ $totalNum }}</td>
                    </tr>
                    <tr>
                        <td>DENOMINATOR</td>
                        <td>{{ $indikator->formula == 1 ? $DataDenum : '' }}</td>
                        @php
                            $totalDenum = 0;
                        @endphp
                        @foreach(range(1, $daysInMonth) as $day)
                            @php
                                $item = $data->where('tgl_tran', date('Y-m-d', strtotime($month . '-' . $day)))->first();
                                $denum = $indikator->formula == 1 ? ($item ? $item->denum : 0) : ''; // Empty if formula is not 1
                                $totalDenum += ($indikator->formula == 1 ? $denum : 0);
                                $statusClass = $item && $item->status == 1 ? 'status-ok' : ($item ? 'status-error' : '');
                            @endphp
                            <td class="{{ $statusClass }}">{{ $denum }}</td>
                        @endforeach
                        <td>{{ $indikator->formula == 1 ? $totalDenum : '' }}</td>
                    </tr>
                    <tr>
                        <td>CAPAIAN</td>
                        <td>{{$Capaian}}</td>
                        @foreach(range(1, $daysInMonth) as $day)
                            @php
                                $item = $data->where('tgl_tran', date('Y-m-d', strtotime($month . '-' . $day)))->first();
                                $num = $item ? $item->num : 0;
                                $denum = $indikator->formula == 1 ? ($item ? $item->denum : 0) : 1; // Use 1 to avoid division by zero in formula 2
                                
                                if ($indikator->formula == 1) {
                                    // Formula 1: Percentage calculation
                                    $hasil = ($denum > 0) ? round(($num / $denum) * 100, 2) . '%' : '0%';
                                } else {
                                    // Formula 2: Display NUM value
                                    $hasil = $num;
                                }
                                
                                $statusClass = $item && $item->status == 1 ? 'status-ok' : ($item ? 'status-error' : '');
                            @endphp
                            <td class="{{ $statusClass }}">{{ $hasil }}</td>
                        @endforeach
                        @php
                            if ($indikator->formula == 1) {
                                // Formula 1: Total percentage
                                $totalHasil = ($totalDenum > 0) ? round(($totalNum / $totalDenum) * 100, 2) . '%' : '0%';
                            } else {
                                // Formula 2: Total NUM value
                                $totalHasil = $totalNum;
                            }
                        @endphp
                        <td>{{ $totalHasil }}</td>
                    </tr>
                    <tr>
                        <td>STANDAR</td>
                        <td colspan="{{ $daysInMonth + 2 }}">{{$dataCapaian}}</td>
                    </tr>
                </table> -->
            @endforeach
            <table>
                <tr>
                    <th colspan="2">REKAP CAPAIAN BULAN {{ $bulanNama }} </th>
                </tr>
                <tr>
                    <td>{{ $DataNum }}</td>
                    <td>{{ $totalNum }}</td>
                </tr>
                <tr>
                    <td>{{$DataDenum}}</td>
                    <td>{{ $indikator->formula == 1 ? $totalDenum : '' }}</td>
                </tr>
                <tr>
                    <td>Capaian</td>
                    <td>{{ $totalHasil }}</td>
                </tr>
            </table>
        @endforeach
        
    @endforeach
</body>
</html>
