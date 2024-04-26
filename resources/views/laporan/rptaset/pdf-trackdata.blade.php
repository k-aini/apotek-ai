<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr  bgcolor='#808080'>
        <td style="width: 40px;">No.</td>
        <td style="width: 150px;">Tanggal Barang</td>
        <td style="width: 250px;">Kode Barang</td>
        <td style="width: 250px;">Nama Barang</td>
        <td style="width: 120px;">Unit</td>
        <td style="width: 150px;">SN</td>
        <td style="width: 150px;">Harga</td>
        <td >Tipe</td>
        <td >Merk</td>
        <td >Keterangan</td>
  
        
    
    </tr>
    @php
        $no = 1;
    @endphp
    @if(count($data) > 0)
    @foreach($data as $key => $val) 
    
    <tr>
        <td style="text-align: center;">{{$no}}</td>
        <td style="text-align: center;">{{ datetime_short_id($val->brgTanggalTerima) }}</td>
        <td style="text-align: center;">{{$val->lbBrgKode}}</td>
        <td style="text-align: center;">{{$val->lbBrgNama}}</td>
        <td style="text-align: center;">{{$val->lbUnitNama}}</td>
        <td style="text-align: center;">{{$val->brgSN}}</td> 
        <td style="text-align: center;">{{$val->brgHarga}}</td>  
        <td style="text-align: center;">{{$val->brgTipe}}</td>
        <td style="text-align: center;">{{$val->brgMerk}}</td>  
        <td style="text-align: center;">{{$val->brgKet}}</td>  
    </tr>
    @php
        $no++;
    @endphp
    @endforeach
    @else
    <tr>
        <td style="text-align: center;" colspan="7">Tidak Ada Data</td>    
    </tr>
    @endif
</table>