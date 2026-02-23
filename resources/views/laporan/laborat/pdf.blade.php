<h5><center>LAPORAN KUNJUNGAN LABORATORIUM</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 5%;">No.</td>
        <td style="width: 25%;">PRODUK</td>
        <td style="width: 5%;">X</td>
        <td style="width: 5%;">PX L</td>
        <td style="width: 5%;">PX P</td>
        <td style="width: 5%;">L</td>
        <td style="width: 5%;">P</td>
    </tr>
    @php
        $no = 1;
        $xtotal = 0;
        $pxtotalL = 0;
        $pxtotalP = 0;
        $ltotal = 0;
        $ptotal = 0;
    @endphp
    @foreach($data as $key => $val)
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td style="text-align: center;">{{$val['namaproduk']}}</td>
        <td style="text-align: center;">{{$val['jumlah']}}</td>
        <td style="text-align: center;">{{count($val['pasien']['L'])}}</td>
        <td style="text-align: center;">{{count($val['pasien']['P'])}}</td>
        <td style="text-align: center;">{{$val['L']}}</td>
        <td style="text-align: center;">{{$val['P']}}</td>
    </tr>
    @php
        $xtotal += $val['jumlah']; 
        $pxtotalL += count($val['pasien']['L']); 
        $pxtotalP += count($val['pasien']['P']); 
        $ltotal += $val['L']; 
        $ptotal += $val['P']; 
    @endphp
    @endforeach
    <tr>
        <td colspan="2" style="text-align: right;font-weight: bold;">TOTAL</td>
        <td style="text-align: center;font-weight: bold;">{{number_format($xtotal,0)}}</td>
        <td style="text-align: center;font-weight: bold;">{{number_format($pxtotalL,0)}}</td>
        <td style="text-align: center;font-weight: bold;">{{number_format($pxtotalP,0)}}</td>
        <td style="text-align: center;font-weight: bold;">{{number_format($ltotal,0)}}</td>
        <td style="text-align: center;font-weight: bold;">{{number_format($ptotal,0)}}</td>
    </tr>
</table>