

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 200px;">Nama barang</td>
        <td  style="width: 50px;">Ukuran</td>
        <td  style="width: 50px;">Jumlah</td>
        <td style="width: 80px;">Unit</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{$val->jenisSub->jenis_nama_sub}}</td>
                    <td style="text-align: center;">{{$val->ukuran}}</td>
                    <td style="text-align: center;">{{$val->qty }}</td>
                    <td style="text-align: center;">{{$val->unit->nama }}</td>
                    
            
    </tr>
    @php
        
    @endphp
    @endforeach
</table>