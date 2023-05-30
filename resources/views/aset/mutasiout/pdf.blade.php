<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Kode Barang</td>
        <td style="width: 120px;">Nama Barang</td>
        <td style="width: 150px;">Tanggal Masuk</td>
        <td style="width: 80px;"> Merk</td>
        <td style="width: 250px;">Tipe</td>
        <td style="width: 100px;">SN</td>
        <td style="width: 150px;">Harga</td>
        <td style="width: 100px;">Garansi</td>
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{$val->lbBrgKode}}</td>
        <td style="text-align: center;">{{$val->lbBrgNama}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->barang['brgTanggalTerima']) }}</td>
        <td style="text-align: center;">{{$val->barang->brgMerk}}</td>
        <td style="text-align: center;">{{$val->barang->brgTipe}}</td>
        <td style="text-align: center;">{{$val->barang->brgSN}}</td>
        <td style="text-align: center;">{{$val->barang->brgHarga}}</td>
        <td style="text-align: center;">{{$val->barang->brgGaransi}}</td> 
         

       
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>