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
    @elseif($data->val_status == 1)
        action="{{$urlValidasi}}"
    @else
        action="javascript:void(0)" {{-- Prevent form submission --}}
    @endif
    >
    @csrf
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
                            <td><input @if($data->val_status == 1 || $data->val_status == 2) readonly @endif type="text" name="sum_da" value="{{ isset($data['sum_da']) ? $data['sum_da'] : ''}} " placeholder="Sumber data Validasi" id="sum_da" class="form-control"  required/></td>
                        </tr>
                        <tr>
                            <td>CAPAIAN INDIKATOR</td>
                            <td>{{$data->capaian}}</td>
                        </tr>
                        <tr>
                            <td>JUMLAH DENOMINATOR</td>
                            <!-- <td><input @if($data->val_status == 1 || $data->val_status == 2) readonly @endif type="number" name="jum_denum" value="{{ isset($data['jum_denum']) ? $data['jum_denum'] : ''}} " placeholder="Jumlah Denumerator" id="jum_denum" class="form-control" required/></td> -->
                            <td>
                                <input 
                                    @if($data->val_status == 1 || $data->val_status == 2) 
                                        readonly 
                                    @endif 
                                    type="number" 
                                    name="jum_denum" 
                                    value="{{ isset($data->jum_denum) ? $data->jum_denum : '' }}" 
                                    placeholder="Jumlah Denumerator" 
                                    id="jum_denum" 
                                    class="form-control" 
                                    required
                                />
                            </td>

                        </tr>
                        <tr>
                            <td>JUSTIFIKASI UNTUK VALIDASI</td>
                            <td><input @if($data->val_status == 1 || $data->val_status == 2) readonly @endif type="text" name="jus_val" value="{{ isset($data['jus_val']) ? $data['jus_val'] : ''}} " placeholder="JUSTIFIKASI UNTUK VALIDASI" id="jus_val" class="form-control" required /></td>
                        </tr>
                        <tr> 
                            <td>METODE VALIDASI</td>
                            <td><input @if($data->val_status == 1 || $data->val_status == 2) readonly @endif type="text" name="met_val" value="{{ isset($data['met_val']) ? $data['met_val'] : ''}} " placeholder="METODE VALIDASI" id="met_val" class="form-control" required /></td>
                        </tr>
                        <tr>
                            <td>HASIL VALIDASI</td>
                            <td><textarea @if($data->val_status == 1 || $data->val_status == 2) readonly @endif name="has_val" cols="50" rows="20" placeholder="HASIL VALIDASI" id="has_val" class="form-control" required style="resize: vertical; height: 300px; min-height: 300px;">{{ isset($data['has_val']) ? $data['has_val'] : '' }}</textarea></td>
                        </tr>
                        <tr>
                            <td>HASIL ANALISA</td>
                            <td><textarea @if($data->val_status == 1 || $data->val_status == 2) readonly @endif name="has_ana" cols="40" rows="10" placeholder="HASIL ANALISA" id="has_ana" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;">{{ isset($data['has_ana']) ? $data['has_ana'] : '' }}</textarea></td>
                        </tr>
                        <tr>
                            <td>KESIMPULAN</td>
                            <td><textarea @if($data->val_status == 1 || $data->val_status == 2) readonly @endif name="kesimpulan" cols="40" rows="10" placeholder="KESIMPULAN" id="kesimpulan" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;">{{ isset($data['kesimpulan']) ? $data['kesimpulan'] : '' }}</textarea></td>
                        </tr>
                        <tr>
                            <td>RENCANA TINDAK LANJUT</td>
                            <td><textarea @if($data->val_status == 1 || $data->val_status == 2) readonly @endif name="ren_tin" cols="40" rows="10" placeholder="RENCANA TINDAK LANJUT" id="ren_tin" class="form-control" required autofocus style="resize: vertical; height: 300px; min-height: 300px;">{{ isset($data['ren_tin']) ? $data['ren_tin'] : '' }}</textarea></td>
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
                    @if($data->val_status == 1||$data->val_status == 2)
                        <td class="center-text">
                            <p>Di kirim </p>
                            <p>Tanggal: {{ \Carbon\Carbon::parse($data->val_at)->format('d-m-Y') }}</p>
                        </td>
                    @endif
                    
                    <td></td>
                    @if($data->val_status == 2)
                        <td class="center-text">
                            <p>Sudah Diverifikasi</p>
                            <p>Tanggal: {{ \Carbon\Carbon::parse($data->val_pj_at)->format('d-m-Y') }}</p>
                        </td>
                    @endif
                </tr>
                <tr>
                    @if($data->val_status == 1 || $data->val_status == 2)
                        <td class="center-text">{{ $data->val_by }}</td>
                    @else
                        <td>{{ Auth::user()->name }}</td>
                    @endif
                    <td></td>
                    <td style="text-align: right;">{{$data->user->name}}</td> 
                </tr>
            </tbody>
        </table>

        @if($data->val_status == 0)
            <button type="submit" class="btn btn-success btn-kirim">Kirim</button>
        @elseif($data->val_status == 1)
            @if($data->kepala == Auth::user()->id || Auth::user()->unit == 1)
                <button type="submit" class="btn btn-secondary btn-verifikasi">Verifikasi</button>
            @else
                <center><span class="text-danger">Belum di verifikasi Kepala PJ</span></center>
            @endif
        @elseif($data->val_status == 2)
            <button type="submit" class="btn btn-danger btn-print">Cetak</button>
        @endif

    </div>
</form>

</body>
</html>
<script src="{{ asset('/js/mutu-formLaporanValidasi.js?v='.rand(1,9)) }}"></script>
