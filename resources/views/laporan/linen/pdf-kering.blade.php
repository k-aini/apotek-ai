

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
  
    <tr  bgcolor='#808080'>
        <td style="width: 150px;">Tanggal</td>
        <td style="width: 200px;">Nama Mesin</td>
        <td  style="width: 50px;">Jumlah</td>
        <td style="width: 80px;">PIC</td>
    </tr>
    
    </tr>
    @php
        
    @endphp
    @foreach($data as $val) 
    <tr>
                    <td style="text-align: center;">{{ isset($val->tgl_kering) ? datetime_short_id($val->tgl_kering) : '' }}</td>
                    <td style="text-align: center;">{{$val->mesin->mesin_nama}}</td>
                    <td style="text-align: center;">{{ $val->jumlah . ' ' . $val->satuan }}</td>
                    <td style="text-align: center;">{{$val->pic }}</td>
                    
            
    </tr>
    @php
        
    @endphp
    @endforeach
</table>