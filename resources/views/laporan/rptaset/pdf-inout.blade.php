<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Mutasi</td>
        <td style="width: 250px;">Kode Barang</td>
        <td style="width: 250px;">Nama Barang</td>
        <td style="width: 80px;">Lokasi awal</td>
        <td style="width: 120px;">Lokasi Tujuan</td>
        <td style="width: 150px;">Status</td>
  
        
    
    </tr>
    @php
        $no = 1;
    @endphp
    @foreach($data as $val)
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->hbTanggalMutasi) }}</td>
        <td style="text-align: center;">{{$val->hbBrgKode}}</td>
        <td style="text-align: center;">{{$val->hbBrgNama}}</td>
        <td style="text-align: center;">{{$val->hbAsalUnitNama}}</td>
        <td style="text-align: center;">{{$val->hbUnitNama}}</td>
        <td style="text-align: center;">{{$val->hbStatusMutasi}}</td>  
        
         

       
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
</table>