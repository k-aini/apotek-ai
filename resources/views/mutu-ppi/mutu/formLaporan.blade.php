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
        
    </style>

</head>

        <body>
            <form name="form_print" id="form_print" autocomplete="off" target="_blank" method="GET" action="{{url('indikator/printData')}}">
                <input type="hidden" class="form-control" name="frekuensi" id="frekuensi" value="{{$data->indikator->frekuensi}}" readonly>
                <input type="hidden" class="form-control" name="id" id="id" value="{{$data->indikator_id}}" readonly>
                <input type="hidden" class="form-control" name="idKirim" id="idKirim" value="{{$data->id}}" readonly>
                <input type="hidden" class="form-control" name="bulan_tahun" id="bulan_tahun" value="{{$data->bulan.'-'.$data->tahun}}" readonly>
                <input type="hidden" class="form-control" name="id_ind" id="id_ind" value="{{$data->indikator_unit_id}}" readonly>
                <input type="hidden" name="formula" id="formula" value="{{ $data->indikator->formula }}">
                    <p class="center-text bold">PEMANTAUAN INDIKATOR MUTU UNIT BULAN {{$bulan.' '. $data->tahun}}</p>
                    <div class="row">
                        <div class="col-sm-5">
                            <div class="card">
                                <table width="100%" border="1">
                                <tbody>
                                    <tr>
                                    <td colspan="2">NAMA INDIKATOR</td>
                                    <td colspan="2">TARGET</td>
                                    </tr>
                                    <tr>
                                    <td colspan="2">{{$data->indikator->nama}}</td>
                                    <td colspan="2">{{$data->indikator->ukuran.' '.$data->indikator->standar}}</td>
                                    </tr>
                                    <tr>
                                    <td>DITETAPKAN</td>
                                    <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') }}</td>
                                    <td>DIPANTAU SAMPAI DENGAN</td>
                                    <td>{{'31-'.$data->bulan.'-'.$data->tahun}}</td>
                                    </tr>
                                    <tr>
                                    <td colspan="2">DIMENSI MUTU</td>
                                    <td colspan="2">{{$data->indikator->dimensi}}</td>
                                    
                                    </tr>
                                </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="card">
                                <table width="100%" border="1">
                                <tbody>
                                    <tr>
                                        <td>JENIS INPUT</td>
                                    </tr>
                                    <tr>
                                        <td>{{ $data->jenis->nama }}</td>
                                    </tr>
                                </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card">
                                @if($data->indikator->formula == 1)
                                    <table width="100%" border="1">
                                        <tbody>
                                            <tr>
                                                <td colspan="2" align="center">CARA PERHITUNGAN</td>
                                            </tr>
                                            <tr>
                                                <td>NUMERATOR</td>
                                                <td rowspan="2">X 100%</td>
                                            </tr>
                                            <tr>
                                                <td>DENOMERATOR</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @elseif($data->indikator->formula == 2)
                                    <table width="100%" border="1">
                                        <tbody>
                                            <tr>
                                                <td align="center">CARA PERHITUNGAN</td>
                                            </tr>
                                            <tr>
                                                <td>NUMERATOR</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                            <table width="100%" border="1">
                                <tr>
                                    <td>BULAN</td>
                                    <td>TARGET</td>
                                    <td>CAPAIAN</td>
                                    <td>NUMERATOR</td>
                                    <td>DENUMERATOR</td>
                                </tr>
                                @foreach($aggregatedData as $pemantauan)
                                    <tr>
                                        <td>{{ $pemantauan['month_year'] }}</td>
                                        <td>{{$pemantauan['target']}}</td>
                                        <!-- <td>{{$target->ukuran.' '.$target->standar}}</td> -->
                                        <td>{{ isset($data['capaian']) ? number_format($data['capaian'], 2) : 'No data' }}</td>
                                        <td>{{ $data['total_num'] }}</td>
                                        <td>{{ $data['total_denum'] }}</td>
                                    </tr>
                                @endforeach

                            </table>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div id="harian-container" class="col-md-12" style="display: none;">
                                <div style="height: 350px">
                                        <div id="line-penilaian-unit" class="apex-charts">
                                        </div>
                                </div>
                            </div>
                            <div id="bulanan-container" class="col-md-12" style="display: none;">
                                <div style="height: 350px">
                                    <div id="line-penilaian-unit-bulanan" class="apex-charts">
                                        </div> 
                                </div>
                            </div>
                        </div>
                    </div>




                    <p class="center-text bold">FORMULIR PLAN DO CHECK ACTION (PDCA)</p>

                    <table>
                        <tbody>
                            <tr>
                                <td class="bold">NAMA INDIKATOR:</td>
                                <td>{{$data->indikator->nama}}</td>
                                <td class="bold">PERIODE (BULAN TAHUN):</td>
                                <td>{{$bulan.' '. $data->tahun}}</td>
                                <td class="bold">CAPAIAN:</td>
                                <td>{{$data->capaian}}</td>
                                <td class="bold">TARGET:</td>
                                <td>{{$data->indikator->ukuran.' '.$data->indikator->standar}}</td>
                            </tr>
                        </tbody>
                    </table>

                    <p>&nbsp;</p>

                    <table>
                        <tbody>
                            <tr>
                                <td class="bold">PLAN</td>
                                <td class="bold">CHECK</td>
                            </tr>
                            <tr>
                                <td>{{$data->plann}}</td>
                                <td>{{$data->cek}}</td>
                            </tr>
                            <tr>
                                <td class="bold">DO</td>
                                <td class="bold">ACTION/ACT</td>
                            </tr>
                            <tr>
                                <td>{{$data->do}}</td>
                                <td>{{$data->action}}</td>
                            </tr>
                            <tr>
                                <td class="bold">LANGKAH KERJA UNTUK MENCAPAI TARGET</td>
                                <td class="bold">MASALAH DAN ANALISA MASALAH</td>
                            </tr>
                            <tr>
                                <td>{{$data->langkah}}</td>
                                <td>{{$data->masalah}}</td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bold" align="center">UPAYA PERBAIKAN</td>
                            </tr>
                            <tr>
                                <td colspan="2">{{$data->upaya}}</td>
                            </tr>
                        </tbody>
                    </table>

                    <p>Semarang, {{ date('d-m-Y') }}</p>

                    <table class="signature-section">
                        <tbody>
                            <tr>
                                <td class="center-text">Penanggungjawab Mutu Unit</td>
                                <td class="center-text">Ka/PJs Unit kerja</td>
                                <td class="center-text">Kepala Unit {{$data->unit->nama}}</td>
                            </tr>
                                <tr>
                                
                                    <td class="center-text">
                                        <p>Sudah Dikirim</p>
                                        <p>Tanggal: {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}</p>
                                    </td>
                                
                                    <td></td>
                                    @if($data->validasi_pj == 1)
                                    <td class="center-text">
                                        <p>Sudah Diverifikasi</p>
                                        <p>Tanggal: {{ \Carbon\Carbon::parse($data->validasi_tgl)->format('d-m-Y') }}</p>
                                    </td>
                                    @endif
                                </tr>
                            <tr>
                                <td>{{$data->created_by}}</td>
                                <td>&nbsp;</td>
                                <td>{{$data->user->name}}</td>
                            </tr>
                        </tbody>
                    </table>

                    <p class="center-text bold">SENSUS HARIAN INDIKATOR MUTU UNIT</p>
                    <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><center>MUTU UNIT {{$sensus->first()->indikatorUnit->nama}}</center></h4>
                    </div>
                    <div class="card-body mb-0">
                        <div class="row">
                            <div class="table-container">
                                <!-- <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Indikator</th>
                                            <th>Jenis</th>
                                            <th>Standar</th>
                                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                                <th>{{ str_pad($day, 2, '0', STR_PAD_LEFT) }}</th>
                                            @endfor
                                            <th>AVG</th> 
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($sensus->groupBy('indikator.id') as $index => $groupedData)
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
                                                        // Get data for the specific day
                                                        $dayData = $groupedData->firstWhere('tgl_tran', $year . '-' . $month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));

                                                        // Check if $dayData exists and denum is not zero to prevent division by zero
                                                        $value = ($dayData && $dayData->denum != 0) ? ($dayData->num / $dayData->denum) * 100 : 0;

                                                        // Accumulate the total value and count only if there's a valid value
                                                        if ($value > 0) {
                                                            $totalValues += $value;
                                                            $countValues++;
                                                        }
                                                    @endphp
                                                    <td>{{ number_format($value, 0) }}</td>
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
                                </table> -->
                                
                            </div>
                            <button type="submit" class="btn btn-danger btn-print">Cetak</button>

                        </div>
                    </div>
                </div>
            </form>
        </body>
    

</html>
<script src="{{ asset('/js/mutu-formLaporan.js?v='.rand(1,9)) }}"></script>

<script>
    $(document).ready(function() {
        var frekuensi = $('#frekuensi').val();

        if (frekuensi === 'Harian') {
            $('#harian-container').show();
            $('#bulanan-container').hide();
        }  else if (frekuensi === 'Bulanan') {
            $('#harian-container').hide();
            $('#bulanan-container').show();
        }

        

        
    });
    
</script>