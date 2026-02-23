<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>NO RM</td>
        <td>NAMA</td>
        <td>TGL RUJUKAN</td>
        <td>KETERANGAN</td>
        <td>POLY</td>
        <td>DETAIL</td>
        <td>KELOMPOK PASIEN</td>
    </tr>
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
