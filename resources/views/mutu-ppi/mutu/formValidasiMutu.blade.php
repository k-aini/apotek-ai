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
            height: 60px; 
        }
        .table-container {
            overflow-x: auto; 
        }

        .no-border, .no-border th, .no-border td {
            border: none;
        }
    </style>
</head>

<body>
<form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET"
    @if($data->val_status == 0)
        action="{{$url}}"
    @elseif($data->val_status == 2)
        action="{{$urlPrint}}"
    @else
        action="javascript:void(0)" {{-- Prevent form submission --}}
    @endif
    >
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
                            <td>SUMBER DATA VALIDASI</td>
                            <td><input type="text" name="sum_da" value="" placeholder="Sumber data Validasi" id="sum_da" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <td>CAPAIAN INDIKATOR</td>
                            <td>{{$data->capaian}}</td>
                        </tr>
                        <tr>
                            <td>JUMLAH DENOMINATOR</td>
                            <td><input type="number" name="jum_denum" value="" placeholder="Jumlah Denumerator" id="jum_denum" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <td>JUSTIFIKASI UNTUK VALIDASI</td>
                            <td><input type="text" name="jus_val" value="" placeholder="JUSTIFIKASI UNTUK VALIDASI" id="jus_val" class="form-control" required /></td>
                        </tr>
                        <tr> 
                            <td>METODE VALIDASI</td>
                            <td><input type="text" name="met_val" value="" placeholder="METODE VALIDASI" id="met_val" class="form-control" required /></td>
                        </tr>
                        <tr>
                            <td>HASIL VALIDASI</td>
                            <td><textarea name="has_val" cols="50" rows="20" placeholder="HASIL VALIDASI" id="has_val" class="form-control" required style="resize: vertical; height: 300px; min-height: 300px;"></textarea></td>
                        </tr>
                        <tr>
                            <td>HASIL ANALISA</td>
                            <td><textarea name="has_ana" cols="40" rows="10" placeholder="HASIL ANALISA" id="has_ana" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;"></textarea></td>
                        </tr>
                        <tr>
                            <td>KESIMPULAN</td>
                            <td><textarea name="kesimpulan" cols="40" rows="10" placeholder="KESIMPULAN" id="kesimpulan" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;"></textarea></td>
                        </tr>
                        <tr>
                            <td>RENCANA TINDAK LANJUT</td>
                            <td><textarea name="ren_tin" cols="40" rows="10" placeholder="RENCANA TINDAK LANJUT" id="ren_tin" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;"></textarea></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <br/><br/>

        <!-- Signature Section -->
        <table width="100%" class="no-border">
            <tbody>
                <tr>
                    <td>Mengatahui</td>
                    <td></td>
                    <td style="text-align: right;">Semarang, {{ \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') }}</td>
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

        @if($data->val_status == 0)
            <button type="submit" class="btn btn-success btn-kirim">Kirim</button>
        @elseif($data->val_status == 1)
            <span class="text-danger">Belum di validasi Kepala PJ</span>
        @elseif($data->val_status == 2)
            <button type="submit" class="btn btn-danger btn-print">Cetak</button>
        @endif
    </div>
</form>

</body>
</html>
<script src="{{ asset('/js/mutu-formLaporanValidasi.js?v='.rand(1,9)) }}"></script>
