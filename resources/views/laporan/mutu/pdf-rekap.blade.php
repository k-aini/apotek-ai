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
    <h3><center>REKAP PENCAPAIAN MUTU KSH BULAN {{' '.$tgl_mulai_rekap.' S/D BULAN '.$tgl_selesai_rekap}}</center></h3>

   
        <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    
            <tr  bgcolor='#808080'>
                <th>NO</th>
                <th>NAMA INDIKATOR MUTU</th>
                <th>PERIODE</th>
                <th>JENIS INDIKATOR MUTU</th>
                <th>UNIT PENGINPUT</th>
                <th>NUMERATOR</th>
                <th>DENOMINATOR</th>
                <th>CAPAIAN</th>
                <th>PLAN</th>
                <th>DO</th>
                <th>CHECK</th>
                <th>ACTION</th>
                <th>LANGKAH KERJA UNTUK MENCAPAI TARGET</th>
                <th>ANALISIS MASALAH</th>
                <th>UPAYA PERBAIKAN</th>
            </tr>
            @php
            $no = 1;
            $bulanNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];
                $bulan = $data->first()->bulan ?? null;
                    $namaBulan = $bulanNames[$bulan] ?? $bulan;
            @endphp
            @foreach($data as $val) 
                
            <tr>
                            <td style="text-align: center;">{{$no}}</td>
                            <td style="text-align: center;">{{$val->indikator->nama}}</td>
                            <td style="text-align: center;">{{$namaBulan.' '.$val->tahun }}</td>
                            <td style="text-align: center;">{{$val->jenis->nama }}</td>
                            <td style="text-align: center;">{{$val->unit->nama }}</td>
                            <td style="text-align: center;">{{$val->indikator->num }}</td>
                            <td style="text-align: center;">{{$val->indikator->denum }}</td>
                            <td style="text-align: center;">{{$val->capaian}}</td>
                            <td style="text-align: center;">{{$val->plann}}</td>
                            <td style="text-align: center;">{{$val->do}}</td>
                            <td style="text-align: center;">{{$val->cek}}</td>
                            <td style="text-align: center;">{{$val->action}}</td>
                            <td style="text-align: center;">{{$val->langkah}}</td>
                            <td style="text-align: center;">{{$val->masalah}}</td>
                            <td style="text-align: center;">{{$val->upaya}}</td>
                    
            </tr>
            @php
            $no++;
            @endphp
            @endforeach
        </table>
           
</body>
</html>
