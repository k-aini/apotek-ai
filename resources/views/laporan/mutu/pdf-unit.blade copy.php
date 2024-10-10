<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA MUTU UNIT</title>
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
    <h3><center>DATA LAPORAN UNIT</center></h3>

    <table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
        <tr bgcolor='#808080'>
            <th>NO</th>
            <th>NAMA INDIKATOR MUTU</th>
            <th>JENIS INDIKATOR MUTU</th>
            <th>UNIT</th> 
            <th>BULAN</th>
            <th>TAHUN</th>
            <th>TOTAL NUM</th>
            <th>TOTAL DENUM</th>
            <th>CAPAIAN</th>
            <!-- <th>AKSI</th> -->
        </tr>

        @php
            $no = 1;
            $totalNum = 0; 
            $totalDenum = 0; 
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
                <td style="text-align: center;">{{ $row->indikator->nama}}</td>
                <td style="text-align: center;">{{ $row->jenis->nama }}</td>
                <td style="text-align: center;">{{ $row->unit->nama }}</td>
                <td style="text-align: center;">{{ $namaBulan}}</td>
                <td style="text-align: center;">{{ $row->tahun }}</td>
                <td style="text-align: center;">{{ $row->total_num }}</td>
                <td style="text-align: center;">{{ $row->total_denum }}</td>
                <td style="text-align: center;">{{ $row->capaian.' %'}}</td>
                <!-- <td style="text-align: center;">
                        <button class="btn btn-info btn-sm"
                            data-bs-toggle="modal"
                            data-title="Edit Data: {{ $row->indikator->nama }}"
                            data-post-id="{{ $row->id }}"
                            data-action-url="rptMutu/formEdit?id={{ $row->id }}"
                            data-bs-target="#form-modal">
                            DETAIL
                        </button>
                </td> -->
            </tr>
            @php
                $no++;
            @endphp
        @endforeach

        <tr bgcolor="#f0f0f0">
            <th colspan="6">Total</th>
            <th>{{ $totalNum }}</th>
            <th>{{ $totalDenum }}</th> 
            <th></th> 
        </tr>
    </table> 
</body>



</html>
@push('script-default')

<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rptmutu.js?v='.rand(1,9)) }}"></script>
@endpush
