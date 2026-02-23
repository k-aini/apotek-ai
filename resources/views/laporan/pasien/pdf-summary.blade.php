<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Buku SUMMARY Register Pendaftaran Rawat Jalan</title>
        <style>
            body {
                font-family: "Times New Roman", Times, serif;
                font-size: 12px;
            }
            h3 {
                text-align: center;
                margin-bottom: 10px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 25px;
            }
            th, td {
                border: 1px solid black;
                padding: 4px 6px;
                text-align: center;
            }
            th {
                background-color: #d9edf7;
                font-weight: bold;
            }
            .poli-title {
                font-weight: bold;
                text-transform: uppercase;
                background-color: #f2f2f2;
            }
            .subtotal {
                font-weight: bold;
                border-top: 2px solid black;
            }
            .grandtotal {
                font-weight: bold;
                border-top: 3px double black;
                background-color: #f9f9f9;
            }
        </style>
    </head>
    <body>

        <h3>
            RS KELUARGA SEHAT III SEMARANG<br>
            Buku SUMMARY Register Pendaftaran Rawat Jalan<br>
            <small>
                PERIODE: {{ \Carbon\Carbon::parse($request->bulan_summary_start)->format('d-M-Y') }}
                s/d {{ \Carbon\Carbon::parse($request->bulan_summary_end)->format('d-M-Y') }}
            </small>
        </h3>

        @php
            // Variabel total keseluruhan
            $grandLaki = 0;
            $grandPerempuan = 0;
            $grandBaru = 0;
            $grandLama = 0;
            $grandKunjungan = 0;
        @endphp

        @foreach($data as $poli => $items)
            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 25%;">Nama Kelompok</th>
                        <th colspan="2">Pengunjung</th>
                        <th colspan="2">Kunjungan</th>
                        <th rowspan="2">Jumlah<br>Kunjungan</th>
                    </tr>
                    <tr>
                        <th>Laki-laki</th>
                        <th>Perempuan</th>
                        <th>Baru</th>
                        <th>Lama</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="poli-title">{{ strtoupper($poli) }}</td>
                    </tr>

                    @php
                        $totalLaki = 0;
                        $totalPerempuan = 0;
                        $totalBaru = 0;
                        $totalLama = 0;
                        $totalKunjungan = 0;
                    @endphp

                    @foreach($items as $row)
                        @php
                            $laki = $row->LAKI_BARU + $row->LAKI_LAMA;
                            $perempuan = $row->PEREMPUAN_BARU + $row->PEREMPUAN_LAMA;
                            $baru = $row->LAKI_BARU + $row->PEREMPUAN_BARU;
                            $lama = $row->LAKI_LAMA + $row->PEREMPUAN_LAMA;
                            $jumlah = $baru + $lama;

                            $totalLaki += $laki;
                            $totalPerempuan += $perempuan;
                            $totalBaru += $baru;
                            $totalLama += $lama;
                            $totalKunjungan += $jumlah;
                        @endphp

                        <tr>
                            <td style="text-align:left;">{{ $row->ASURANSI }}</td>
                            <td>{{ $laki }}</td>
                            <td>{{ $perempuan }}</td>
                            <td>{{ $baru }}</td>
                            <td>{{ $lama }}</td>
                            <td>{{ $jumlah }}</td>
                        </tr>
                    @endforeach

                    <tr class="subtotal">
                        <td style="text-align:right;">Jumlah {{ strtoupper($poli) }}</td>
                        <td>{{ $totalLaki }}</td>
                        <td>{{ $totalPerempuan }}</td>
                        <td>{{ $totalBaru }}</td>
                        <td>{{ $totalLama }}</td>
                        <td>{{ $totalKunjungan }}</td>
                    </tr>

                    @php
                        // Akumulasi ke total keseluruhan
                        $grandLaki += $totalLaki;
                        $grandPerempuan += $totalPerempuan;
                        $grandBaru += $totalBaru;
                        $grandLama += $totalLama;
                        $grandKunjungan += $totalKunjungan;
                    @endphp
                </tbody>
            </table>
        @endforeach

        {{-- TOTAL KESELURUHAN --}}
        <table>
            <tr class="grandtotal">
                <td style="text-align:right;">TOTAL KESELURUHAN</td>
                <td>{{ $grandLaki }}</td>
                <td>{{ $grandPerempuan }}</td>
                <td>{{ $grandBaru }}</td>
                <td>{{ $grandLama }}</td>
                <td>{{ $grandKunjungan }}</td>
            </tr>
        </table>

    </body>
</html>
