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
        background-color: #ffffff;
    }
    .status-error {
        background-color: #ffcccc;
    }
</style>

<body>
    <h3><center>REKAP PENCAPAIAN MUTU KSH BULAN {{' '.$tgl_mulai_rekap.' S/D BULAN '.$tgl_selesai_rekap}}</center></h3>

    <table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
        <tr bgcolor='#808080'>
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
            <th>Status</th>
            <th>Verifikasi</th>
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
            @php
                $status = $val->telat == 0 ? 'Tepat waktu' : 'Terlambat baru di input tgl. ' . $val->tanggal;
                $validasi = $val->validasi_pj == 0 
                            ? 'Belum diverifikasi' 
                            : 'Diverifikasi tanggal ' . \Carbon\Carbon::parse($val->validasi_tgl)->format('d-m-Y');
                $rowClass = $val->telat == 0 ? 'status-ok' : 'status-error';
            @endphp

            <tr class="{{ $rowClass }}">
                <td>{{$no}}</td>
                <td>{{$val->indikator->nama}}</td>
                <td>{{$namaBulan . ' ' . $val->tahun }}</td>
                <td>{{$val->jenis->nama}}</td>
                <td>{{$val->unit->nama}}</td>
                <td>{{$val->total_num}}</td>
                <td>{{$val->total_denum}}</td>
                <td>{{$val->capaian.' %'}}</td>
                <td>{{$val->plann}}</td>
                <td>{{$val->do}}</td>
                <td>{{$val->cek}}</td>
                <td>{{$val->action}}</td>
                <td>{{$val->langkah}}</td>
                <td>{{$val->masalah}}</td>
                <td>{{$val->upaya}}</td>
                <td>{{$status}}</td>
                <td>{{$validasi}}</td>
            </tr>

            @php
            $no++;
            @endphp
        @endforeach
    </table>
    
</body>

</html>

