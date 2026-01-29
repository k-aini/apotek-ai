<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Mutasi</td>
        <td style="width: 250px;">Kode Barang</td>
        <td style="width: 250px;">Nama Barang</td>
        <td style="width: 250px;">Nama Golongan</td>
        <td >Tipe</td>
        <td style="width: 80px;">Lokasi awal</td>
        <td style="width: 120px;">Lokasi Tujuan</td>
        <td style="width: 150px;">Status</td>
        <td style="width: 150px;">Kondisi</td>
        <td style="width: 50px;">qty</td>
        <td style="width: 50px;">harga</td>  
        <td >Suplier</td> 
        
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->tgl_mutasi) }}</td>
        <td style="text-align: center;">{{$val->brgKode}}</td>
        <td style="text-align: center;">{{$val->brgNama}}</td>
        <td style="text-align: center;">{{$val->nama_golongan}}</td>
        <td style="text-align: center;">{{$val->brgTipe}}</td>
        <td style="text-align: center;">{{$val->unitAwal}}</td>
        <td style="text-align: center;">{{$val->unitTujuan}}</td>
        <td style="text-align: center;">{{$val->status}}</td>  
        <td style="text-align: center;">{{$val->kondisi}}</td> 
        <td style="text-align: center;">{{$val->qty}}</td>
        <td style="text-align: center;">{{ 'Rp. ' . number_format($val->qty * $val->brgHarga, 0, ',', '.') }}</td>  
        <td style="text-align: center;">{{$val->nama_suplier}}</td> 
         

       
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>