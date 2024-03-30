

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Nama barang</td>
        <td  style="width: 50px;">Ukuran</td>
        <td  style="width: 50px;">Jumlah</td>
        <td style="width: 80px;">Harga</td>
        <td style="width: 80px;">Total Harga</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{ isset($val->tgl_beli) ? datetime_short_id($val->tgl_beli) : '' }}</td>
                    <td style="text-align: center;">{{$val->nama}}</td>
                    <td style="text-align: center;">{{$val->ukuran}}</td>
                    <td style="text-align: center;">{{$val->qty }}</td>
                    <td style="text-align: center;">{{$val->harga }}</td>
                    <td style="text-align: center;">{{$val->total_harga }}</td>
            
    </tr>
    @php
        
    @endphp
    @endforeach
</table>