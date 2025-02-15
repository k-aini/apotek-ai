<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #ADD8E6; font-weight: bold; text-align: center;">
        <td>No.</td>
        <td>POLIKLINIK</td>
        <td>TINDAKAN</td>
        <td>JUMLAH</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
        
    @endphp
    @foreach($data as $val)
    <tr>
        <td >{{$no}}</td>
        <td >{{$val->FMPKLINIKN}}</td>
        <td >{{$val->FMPPRODUKN}}</td>
        <td >{{$val->jumlah_kunjungan}}</td>
    </tr>
    @php
        $no++;
        $total += $val->jumlah_kunjungan;
    @endphp
    @endforeach
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
        <td style="text-align: center; font-weight: bold;">{{ number_format($total, 0) }}</td>
    </tr>
</table>
