<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>NO RM</td>
        <td>DIAGNOSA</td>
        <td>TANGGAL</td>
        <td>D. PERUJUK</td>
        <td>DPJP</td>
        <td>JENIS PASIEN</td>
        <td>DARI</td>
        @if($request->sumber_data == 'BRJ' && $request->jenis_pasien_rujuk == 1)
        <td>RUJUKAN</td>
        @endif
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->NORM}}</td>
        <td style="text-align: center;">{{$val->DIAGNOSA}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->DATE)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->dokter_perunjuk}}</td> 
        <td style="text-align: center;">{{$val->DPJP}}</td>
        <td style="text-align: center;">{{$val->Jenis_pasien}}</td>
        <td style="text-align: center;">{{$val->rujukan_dari}}</td>
        @if($request->sumber_data == 'BRJ' && $request->jenis_pasien_rujuk == 1)
        <td style="text-align: center;">{{$val->RUJUK_FKTP}}</td>
        @endif
    </tr>
    @php
        $no++;
        $total++;
    @endphp
    @endforeach
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
        <td style="text-align: center; font-weight: bold;">{{ number_format($total, 0) }}</td>
    </tr>
</table>
