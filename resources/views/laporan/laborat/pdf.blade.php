<h5><center>LAPORAN KUNJUNGAN LABORATORIUM</center></h5>
<h6><center>PERIODE {{$request->tgl_mulai}} S/D {{$request->tgl_selesai}}</center></h6>
<br>
<table class="table table-bordered" border="1" style="width: 100%; border-collapse: collapse;">
    <tr bgcolor='#808080' style="color: white;">
        <td style="width: 5%; text-align: center;">No.</td>
        <td style="width: 25%; text-align: center;">PRODUK</td>
        <td style="width: 5%; text-align: center;">X</td>
        <td style="width: 5%; text-align: center;">PX L</td>
        <td style="width: 5%; text-align: center;">PX P</td>
        <td style="width: 5%; text-align: center;">L</td>
        <td style="width: 5%; text-align: center;">P</td>
        <td style="width: 10%; text-align: center;">Harga Satuan</td>
        <td style="width: 10%; text-align: center;">Harga Total</td>
    </tr>
    @php
        $no = 1;
        $xtotal = 0;
        $pxtotalL = 0;
        $pxtotalP = 0;
        $ltotal = 0;
        $ptotal = 0;
        $grandTotalHarga = 0;
    @endphp
    @foreach($data as $key => $val)
    @php
        // PERBAIKAN: Hitung dulu di sini sebelum ditampilkan di <td>
        $subTotalItem = $val['jumlah'] * $val['harga_satuan'];
        
        // Akumulasi total keseluruhan
        $xtotal += $val['jumlah']; 
        $pxtotalL += count($val['pasien']['L']); 
        $pxtotalP += count($val['pasien']['P']); 
        $ltotal += $val['L']; 
        $ptotal += $val['P']; 
        $grandTotalHarga += $subTotalItem;
    @endphp
    <tr>
        <td style="text-align: center;">{{$no++}}</td>
        <td style="text-align: left; padding-left: 5px;">{{$val['namaproduk']}}</td>
        <td style="text-align: center;">{{$val['jumlah']}}</td>
        <td style="text-align: center;">{{count($val['pasien']['L'])}}</td>
        <td style="text-align: center;">{{count($val['pasien']['P'])}}</td>
        <td style="text-align: center;">{{$val['L']}}</td>
        <td style="text-align: center;">{{$val['P']}}</td>
        <td style="text-align: right; padding-right: 5px;">{{ number_format($val['harga_satuan'], 0, ',', '.') }}</td>
        <td style="text-align: right; padding-right: 5px;">{{ number_format($subTotalItem, 0, ',', '.') }}</td>
    </tr>
    @endforeach
    <tr style="background-color: #eee; font-weight: bold;">
        <td colspan="2" style="text-align: right;">TOTAL</td>
        <td style="text-align: center;">{{number_format($xtotal, 0, ',', '.')}}</td>
        <td style="text-align: center;">{{number_format($pxtotalL, 0, ',', '.')}}</td>
        <td style="text-align: center;">{{number_format($pxtotalP, 0, ',', '.')}}</td>
        <td style="text-align: center;">{{number_format($ltotal, 0, ',', '.')}}</td>
        <td style="text-align: center;">{{number_format($ptotal, 0, ',', '.')}}</td>
        <td bgcolor="#808080"></td>
        <td style="text-align: right; padding-right: 5px;">{{number_format($grandTotalHarga, 0, ',', '.')}}</td>
    </tr>
</table>