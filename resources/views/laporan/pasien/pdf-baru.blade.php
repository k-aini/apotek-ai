<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>RM PASIEN</td>
        <td>PASIEN</td>
        <td>TGL KUNJUNGAN</td>
        <td>POLY KUNJUNGAN</td>
        <td>ALAMAT</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $key => $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->KPKD_PASIEN}}</td>
        <td style="text-align: center;">{{$val->NAMAPASIEN}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->KPTGL_PERIKSA)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->FMPKLINIKN}}</td> 
        <td style="text-align: center;">{{$val->ALAMAT}}</td> 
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
