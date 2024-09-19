<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pemantauan Indikator Mutu</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .center-text {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .signature-section td {
            height: 60px; /* Space for signatures */
        }
        .table-container {
            overflow-x: auto; 
        }

        /* Remove border for specific table */
        .no-border, .no-border th, .no-border td {
            border: none;
        }
    </style>
</head>

<body>
    <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('indikator/printDataValidasi')}}">
        <input type="hidden" class="form-control" name="id" id="id" value="{{$data->id}}" readonly>
        <p class="center-text bold">LAPORAN VALIDASI MUTU UNIT {{' '.$data->unit->nama}} <br/>
            RS KELUARGA SEHAT III SEMARANG
        </p>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    Bulan {{ $bulan.' '.$year }}
                    <table width="100%" border="1">
                        <tbody>
                            <tr>
                                <td>JUDUL INDIKATOR</td>
                                <td>{{$dataIndikator->nama}}</td>
                            </tr>
                            <tr>
                                <td>NUMERATOR</td>
                                <td>{{$dataIndikator->num}}</td>
                            </tr>
                            <tr>
                                <td>DENOMINATOR</td>
                                <td>{{$dataIndikator->denum}}</td>
                            </tr>
                            <tr>
                                <td>SUMBER DATA</td>
                                <td>{{$data->indikator->sumber_data}}</td>
                            </tr>
                            <tr>
                                <td>CAPAIAN INDIKATOR</td>
                                <td>{{$data->capaian}}</td>
                            </tr>
                            <tr>
                                <td>TARGET CAPAIAN</td>
                                <td>{{$dataIndikator->ukuran.''.$dataIndikator->standar}}</td>
                            </tr>
                            <tr>
                                <td>JUSTIFIKASI PERLU VALIDASI</td>
                                <td>{{$data->jenis->nama}}</td>
                            </tr>
                            <tr>
                                <td>METODE VALIDASI</td>
                                <td>{{$dataIndikator->metode_pengumpulan}}</td>
                            </tr>
                            <tr>
                                <td>HASIL VALIDASI</td>
                                <td>{{$data->indikator->dimensi}}</td>
                            </tr>
                            <tr>
                                <td>HASIL ANALISA</td>
                                <td>{{$data->indikator->dimensi}}</td>
                            </tr>
                            <tr>
                                <td>KESIMPULAN</td>
                                <td>{{$data->masalah}}</td>
                            </tr>
                            <tr>
                                <td>RENCANA TINDAK LANJUT</td>
                                <td>{{$data->langkah}}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <br/>
            <br/>

            <table width="100%" class="no-border">
                <tbody>
                    <tr>
                        <td>Mengatahui</td>
                        <td></td>
                        <td style="text-align: right;"> Semarang, {{ \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') }}</td>
                    </tr>
                    <tr style="height: 100px;">
                        <td></td>
                        @if($data->validasi_pj == 1)
                                    <td class="center-text">
                                        <p>Sudah Diverifikasi</p>
                                        <p>Tanggal: {{ \Carbon\Carbon::parse($data->validasi_tgl)->format('d-m-Y') }}</p>
                                    </td>
                        @endif
                        <td></td>
                    </tr>
                    <tr>
                        <td>{{$data->penanggungjawab}}</td>
                        <td></td>
                        <td style="text-align: right;">{{$data->user->name}}</td> 
                    </tr>
                </tbody>
            </table>

            <button type="submit" class="btn btn-danger btn-print">Cetak</button>
        </div>
    </form>
</body>
</html>
<script src="{{ asset('/js/mutu-formLaporanValidasi.js?v='.rand(1,9)) }}"></script>
