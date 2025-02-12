<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>NO BPJS</td>
        <td>NO RM</td>
        <td>KLINIK/DOKTER PERUNJUK</td>
        <td>TGL RUJUKAN</td>
        <td>TUJUAN POLY</td>
        <td>DPJP</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
        $uniqueData = collect($data)->unique('no_rujukan'); 
    @endphp
    @foreach($uniqueData as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->no_bpjs}}</td>
        <td style="text-align: center;">{{$val->no_rm}}</td>
        <td style="text-align: center;">{{$val->faskes_perunjuk}}</td>
        <td style="text-align: center;">
            {{ \Carbon\Carbon::parse($val->tgl_rujukan)->format('d-m-Y') }}
        </td>
        <td style="text-align: center;">{{$val->nama_poli}}</td>
        <td style="text-align: center;">{{'dr. '.$val->nama_dokter}}</td>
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
