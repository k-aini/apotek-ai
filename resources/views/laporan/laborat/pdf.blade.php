<h5><center>LAPORAN KUNJUNGAN LABORATORIUM</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 5%;">No.</td>
        <td style="width: 25%;">PRODUK</td>
        <td style="width: 5%;">X</td>
    </tr>
    @php
        $no = 1;
        $total = 0;
    @endphp
    @foreach($data as $key => $val)
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td style="text-align: center;">{{$val['namaproduk']}}</td>
        <td style="text-align: center;">{{$val['jumlah']}}</td>
    </tr>
    @endforeach
    <tr>
        <td style="text-align: right;font-weight: bold;"> TOTAL </td>
        <td style="text-align: right;font-weight: bold;">{{number_format($total,0)}}</td>
    </tr>
</table>