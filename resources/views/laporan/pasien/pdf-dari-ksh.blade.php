<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td rowspan="2">No.</td>
        <td rowspan="2">NO RM</td>
        <td rowspan="2">NAMA</td>
        <td rowspan="2">TGL RUJUKAN</td>
        <td rowspan="2">KETERANGAN</td>
        <td rowspan="2">POLY</td>
        <td rowspan="2">DETAIL</td>
        <td rowspan="2">KELOMPOK PASIEN</td>
        @if(isset($request) && $request->jenis_rujukan == 4)
            <td colspan="2">ASAL</td>
            <td colspan="2">TUJUAN</td>
        @endif
    </tr>
    @if(isset($request) && $request->jenis_rujukan == 4)
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>TGL</td>
        <td>DOKTER</td>
        <td>TGL</td>
        <td>DOKTER</td>
    </tr>
    @endif
    @php
        $no = 1;
        $total = 0;
        
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->SURAT_NORM}}</td>
        <td style="text-align: center;">{{$val->NAMAPASIEN}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->SURAT_TGL)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->SURAT_JENIS_DESC}}</td>
        <td style="text-align: center;">{{$val->FMPKLINIKN}}</td>
        <td style="text-align: center;">{{$val->detail}}</td>
        <td style="text-align: center;">{{$val->CUSTOMER_NAME}}</td>
        @if(isset($request) && $request->jenis_rujukan == 4)
            <td style="text-align: center;">{{ \Carbon\Carbon::parse($val->SURAT_TGL)->format('d-m-Y') }}</td>
            <td style="text-align: center;">{{ $val->DOKTER_ASAL }}</td>
            <td style="text-align: center;">{{ \Carbon\Carbon::parse($val->SURAT_TGL)->format('d-m-Y') }}</td>
            <td style="text-align: center;">{{ $val->TUJUAN_DOKTER }}</td>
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
        @if(isset($request) && $request->jenis_rujukan == 4)
            <td colspan="6"></td>
        @else
            <td colspan="4"></td>
        @endif
    </tr>
</table>
