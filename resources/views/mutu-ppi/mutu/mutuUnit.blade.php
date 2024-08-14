<!DOCTYPE html>
@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush
@section('content')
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
        .table-container {
            overflow-x: auto; /* Enables horizontal scrolling */
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <h4 class="mb-0"><center>MUTU UNIT {{$data->first()->indikator->unit->nama}}</center></h4>
    </div>
    <div class="card-body mb-0">
        <div class="row">
            <div class="table-container">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Indikator</th>
                            <th>Jenis</th>
                            <th>Standar</th>
                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                <th>{{ str_pad($day, 2, '0', STR_PAD_LEFT) }}</th>
                            @endfor
                            <th>AVG</th> <!-- Average column header -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->groupBy('indikator.id') as $index => $groupedData)
                            @php
                                $totalValues = 0;
                                $countValues = 0;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $groupedData->first()->indikator->nama }}</td>
                                <td>{{ $groupedData->first()->indikator->jenis->nama }}</td>
                                <td>{{ $groupedData->first()->indikator->standar }}</td>
                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    @php
                                        $dayData = $groupedData->firstWhere('tgl_tran', $year . '-' . $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                                        $value = $dayData ? ($dayData->num / $dayData->denum) * 100 : 0; // Changed '-' to 0
                                        if ($value > 0) { // Only consider values greater than 0 for averaging
                                            $totalValues += $value;
                                            $countValues++;
                                        }
                                    @endphp
                                    <td>
                                        {{ number_format($value, 0) }}
                                    </td>
                                @endfor
                                <td>
                                    @php
                                        $average = $countValues ? $totalValues / $countValues : 0;
                                    @endphp
                                    {{ number_format($average, 0) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
@endsection
